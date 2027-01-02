<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\GraphQL\Stream\Resolvers;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use LastDragon_ru\LaraASP\Eloquent\ModelHelper;
use Nuwave\Lighthouse\Execution\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Override;

use function is_a;

class ModelRelation extends Resolver {
    public function __construct(
        /**
         * @var class-string<EloquentModel>
         */
        public readonly string $model,
        /**
         * @var non-empty-string
         */
        public readonly string $relation,
    ) {
        // empty
    }

    #[Override]
    public ?string $type {
        get {
            // @phpstan-ignore function.alreadyNarrowedType (cached value may refer to an unknown model/class)
            $helper = is_a($this->model, EloquentModel::class, true)
                ? new ModelHelper($this->model)
                : null;
            $type   = $helper?->isRelation($this->relation) === true
                ? $helper->getRelation($this->relation)->getRelated()::query()::class
                : null;

            return $type;
        }
    }

    /**
     * @return ?EloquentBuilder<EloquentModel>
     */
    #[Override]
    public function __invoke(mixed $root, array $args, GraphQLContext $context, ResolveInfo $info): ?EloquentBuilder {
        return $root instanceof $this->model
            ? (new ModelHelper($root))->getRelation($this->relation)->getQuery()
            : null;
    }
}
