<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\GraphQL\Stream\Resolvers;

use LastDragon_ru\LaraASP\Core\Application\ContainerResolver;
use Nuwave\Lighthouse\Execution\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Override;
use ReflectionClass;
use ReflectionNamedType;

use function class_exists;
use function method_exists;

class Method extends Resolver {
    public function __construct(
        protected readonly ContainerResolver $container,
        /**
         * @var class-string
         */
        public readonly string $class,
        /**
         * @var non-empty-string
         */
        public readonly string $method,
    ) {
        // empty
    }

    #[Override]
    public ?string $type {
        get {
            return $this->type();
        }
    }

    #[Override]
    public function __invoke(mixed $root, array $args, GraphQLContext $context, ResolveInfo $info): ?object {
        // @phpstan-ignore method.dynamicName, return.type (it is fine here 😅)
        return $this->container->getInstance()->make($this->class)->{$this->method}(...$args);
    }

    /**
     * @see https://github.com/PHPCSStandards/PHP_CodeSniffer/issues/1493
     *
     * @return ?class-string
     */
    private function type(): ?string {
        if (!method_exists($this->class, $this->method)) {
            return null;
        }

        $method = (new ReflectionClass($this->class))->getMethod($this->method);

        if (!$method->isPublic() || $method->isStatic()) {
            return null;
        }

        $type = $method->getReturnType();
        $type = $type instanceof ReflectionNamedType
            ? $type->getName()
            : null;
        $type = $type !== null && class_exists($type)
            ? $type
            : null;

        return $type;
    }
}
