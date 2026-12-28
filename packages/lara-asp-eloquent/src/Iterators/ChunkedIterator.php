<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\Eloquent\Iterators;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Override;

use function count;

/**
 * The iterator that grabs rows by chunk.
 *
 * Similar to {@link \Illuminate\Database\Query\Builder::chunk()} but uses
 * generators instead of {@link \Closure}. Be careful: do not modify/delete
 * the items during iteration, otherwise you will get unexpected results
 * (for example, missing items). If you need to modify or delete items during
 * iteration, you can use {@link ChunkedChangeSafeIterator}.
 *
 * @see      ChunkedChangeSafeIterator
 *
 * @template TItem of Model
 *
 * @extends IteratorImpl<TItem>
 */
class ChunkedIterator extends IteratorImpl {
    #[Override]
    protected function getChunk(Builder $builder, int $chunk): Collection {
        return $builder
            ->offset($this->getOffset())
            ->limit($chunk)
            ->get();
    }

    #[Override]
    protected function chunkProcessed(Collection $items): bool {
        $this->setOffset($this->getOffset() + count($items));

        return parent::chunkProcessed($items);
    }

    #[Override]
    public function getOffset(): int {
        return (int) parent::getOffset();
    }
}
