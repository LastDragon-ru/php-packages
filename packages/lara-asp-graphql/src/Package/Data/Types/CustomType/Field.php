<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\GraphQL\Package\Data\Types\CustomType;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use LastDragon_ru\LaraASP\GraphQL\Package\Data\Models\TestObject;

/**
 * @internal
 */
class Field {
    /**
     * @return EloquentBuilder<TestObject>
     */
    public function __invoke(): EloquentBuilder {
        return TestObject::query();
    }
}
