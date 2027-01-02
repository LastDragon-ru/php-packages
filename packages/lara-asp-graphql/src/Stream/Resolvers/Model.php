<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\GraphQL\Stream\Resolvers;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Nuwave\Lighthouse\Execution\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Override;

use function is_a;

class Model extends Resolver {
    public function __construct(
        /**
         * @var class-string<EloquentModel>
         */
        public readonly string $model,
    ) {
        // empty
    }

    #[Override]
    public ?string $type {
        get {
            // @phpstan-ignore function.alreadyNarrowedType (cached value may refer to an unknown model/class)
            return is_a($this->model, EloquentModel::class, true)
                ? $this->model::query()::class
                : null;
        }
    }

    /**
     * @return EloquentBuilder<EloquentModel>
     */
    #[Override]
    public function __invoke(mixed $root, array $args, GraphQLContext $context, ResolveInfo $info): EloquentBuilder {
        return $this->model::query();
    }
}
