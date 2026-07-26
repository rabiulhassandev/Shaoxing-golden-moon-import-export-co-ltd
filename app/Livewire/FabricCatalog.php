<?php

namespace App\Livewire;

use App\Enums\WeightClass;
use App\Models\Category;
use App\Models\Fabric;
use App\Models\Pattern;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class FabricCatalog extends Component
{
    use WithPagination;

    private const PER_PAGE = 12;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    /** @var list<string> Category slugs. */
    #[Url(as: 'category', except: [])]
    public array $categories = [];

    /** @var list<string> Pattern slugs. */
    #[Url(as: 'pattern', except: [])]
    public array $patterns = [];

    /** @var list<string> WeightClass values. */
    #[Url(as: 'weight', except: [])]
    public array $weights = [];

    #[Url(as: 'sort', except: 'featured')]
    public string $sort = 'featured';

    /** Slug of the fabric shown in the quick view modal. */
    public ?string $quickView = null;

    /**
     * Any filter change invalidates the current page number.
     */
    public function updated(string $property): void
    {
        if ($property !== 'page') {
            $this->resetPage();
        }
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'categories', 'patterns', 'weights']);
        $this->resetPage();
    }

    public function openQuickView(string $slug): void
    {
        $this->quickView = $slug;
    }

    public function closeQuickView(): void
    {
        $this->quickView = null;
    }

    public function hasActiveFilters(): bool
    {
        return $this->search !== ''
            || $this->categories !== []
            || $this->patterns !== []
            || $this->weights !== [];
    }

    #[Computed]
    public function quickViewFabric(): ?Fabric
    {
        if ($this->quickView === null) {
            return null;
        }

        return Fabric::query()
            ->active()
            ->with(['category', 'pattern', 'primaryImage'])
            ->where('slug', $this->quickView)
            ->first();
    }

    public function render(): View
    {
        return view('livewire.fabric-catalog', [
            'fabrics' => $this->fabricsQuery()->paginate(self::PER_PAGE),
            'categoryOptions' => Category::query()->active()->browsable()->ordered()->get(),
            'patternOptions' => Pattern::query()->active()->ordered()->get(),
            'weightOptions' => WeightClass::cases(),
        ]);
    }

    /**
     * @return Builder<Fabric>
     */
    private function fabricsQuery(): Builder
    {
        return Fabric::query()
            ->active()
            ->with(['category', 'primaryImage'])
            ->when($this->search !== '', function (Builder $query): void {
                // "!" as the escape character keeps this identical on MySQL and
                // SQLite; a backslash is only an escape by default on MySQL.
                $term = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], trim($this->search)).'%';

                $query->where(function (Builder $query) use ($term): void {
                    foreach (['name', 'composition', 'short_description'] as $index => $column) {
                        $method = $index === 0 ? 'whereRaw' : 'orWhereRaw';

                        $query->{$method}("{$column} LIKE ? ESCAPE '!'", [$term]);
                    }
                });
            })
            ->when($this->categories !== [], fn (Builder $query) => $query->whereHas(
                'category',
                fn (Builder $query) => $query->whereIn('slug', $this->categories),
            ))
            ->when($this->patterns !== [], fn (Builder $query) => $query->whereHas(
                'pattern',
                fn (Builder $query) => $query->whereIn('slug', $this->patterns),
            ))
            ->when($this->weights !== [], fn (Builder $query) => $query->whereIn('weight_class', $this->weights))
            ->tap(fn (Builder $query) => $this->applySort($query));
    }

    /**
     * @param  Builder<Fabric>  $query
     */
    private function applySort(Builder $query): void
    {
        match ($this->sort) {
            'name' => $query->orderBy('name'),
            'lightest' => $query->orderBy('weight_gsm'),
            'heaviest' => $query->orderByDesc('weight_gsm'),
            default => $query->orderByDesc('is_featured')->orderBy('sort_order')->orderBy('name'),
        };
    }
}
