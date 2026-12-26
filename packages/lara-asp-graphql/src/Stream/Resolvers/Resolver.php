<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\GraphQL\Stream\Resolvers;

use Nuwave\Lighthouse\Execution\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

abstract class Resolver {
    /**
     * @var ?class-string
     */
    abstract public ?string $type {
        get;
    }

    /**
     * @param array<array-key, mixed> $args
     */
    abstract public function __invoke(mixed $root, array $args, GraphQLContext $context, ResolveInfo $info): ?object;
}
