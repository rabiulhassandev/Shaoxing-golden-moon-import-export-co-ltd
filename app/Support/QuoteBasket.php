<?php

namespace App\Support;

use App\Models\Fabric;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Session\Store;

/**
 * Session-backed list of fabrics a visitor has shortlisted for a quote.
 * Emptied once the inquiry it feeds has been submitted.
 */
class QuoteBasket
{
    private const SESSION_KEY = 'quote_basket';

    private const MAX_ITEMS = 20;

    public function __construct(private readonly Store $session) {}

    /**
     * @return list<int>
     */
    public function ids(): array
    {
        /** @var list<int> $ids */
        $ids = $this->session->get(self::SESSION_KEY, []);

        return $ids;
    }

    public function count(): int
    {
        return count($this->ids());
    }

    public function isEmpty(): bool
    {
        return $this->ids() === [];
    }

    public function has(int $fabricId): bool
    {
        return in_array($fabricId, $this->ids(), true);
    }

    public function add(int $fabricId): void
    {
        $ids = $this->ids();

        if (in_array($fabricId, $ids, true) || count($ids) >= self::MAX_ITEMS) {
            return;
        }

        $ids[] = $fabricId;

        $this->session->put(self::SESSION_KEY, $ids);
    }

    public function remove(int $fabricId): void
    {
        $ids = array_values(array_filter(
            $this->ids(),
            fn (int $id): bool => $id !== $fabricId,
        ));

        $this->session->put(self::SESSION_KEY, $ids);
    }

    public function toggle(int $fabricId): bool
    {
        if ($this->has($fabricId)) {
            $this->remove($fabricId);

            return false;
        }

        $this->add($fabricId);

        return true;
    }

    public function clear(): void
    {
        $this->session->forget(self::SESSION_KEY);
    }

    public function isFull(): bool
    {
        return $this->count() >= self::MAX_ITEMS;
    }

    /**
     * Fabrics still active in the catalog, in the order they were added.
     *
     * @return Collection<int, Fabric>
     */
    public function fabrics(): Collection
    {
        $ids = $this->ids();

        if ($ids === []) {
            /** @var Collection<int, Fabric> $empty */
            $empty = Fabric::query()->whereRaw('1 = 0')->get();

            return $empty;
        }

        return Fabric::query()
            ->active()
            ->whereKey($ids)
            ->with(['category', 'primaryImage'])
            ->get()
            ->sortBy(fn (Fabric $fabric): int => array_search($fabric->getKey(), $ids, true))
            ->values();
    }
}
