<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\CoreValue;
use App\Models\Fabric;
use App\Models\ProcessStep;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'featuredFabrics' => Fabric::query()
                ->active()
                ->featured()
                ->with(['category', 'primaryImage'])
                ->ordered()
                ->take(4)
                ->get(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'coreValues' => CoreValue::query()->active()->ordered()->get(),
            'testimonials' => Testimonial::query()->active()->ordered()->get(),
        ]);
    }

    public function sourcingProcess(): View
    {
        return view('pages.sourcing-process', [
            'steps' => ProcessStep::query()->active()->ordered()->get(),
        ]);
    }

    public function quality(): View
    {
        return view('pages.quality', [
            // Empty until a certification is verified and activated in the admin.
            'certifications' => Certification::query()->active()->ordered()->get(),
        ]);
    }

    public function fabric(Fabric $fabric): View
    {
        abort_unless($fabric->is_active, 404);

        $fabric->load(['category', 'pattern', 'images']);

        return view('pages.fabrics.show', [
            'fabric' => $fabric,
            'relatedFabrics' => $this->relatedFabrics($fabric),
        ]);
    }

    /**
     * Fabrics from the same category first, topped up from the rest of the
     * catalog so the row is never sparse.
     *
     * @return Collection<int, Fabric>
     */
    private function relatedFabrics(Fabric $fabric): Collection
    {
        return Fabric::query()
            ->active()
            ->whereKeyNot($fabric->getKey())
            ->with(['category', 'primaryImage'])
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$fabric->category_id])
            ->tap(fn (Builder $query) => $query->orderBy('sort_order')->orderBy('name'))
            ->take(8)
            ->get();
    }
}
