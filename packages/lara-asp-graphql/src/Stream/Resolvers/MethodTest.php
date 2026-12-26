<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\GraphQL\Stream\Resolvers;

use Error;
use LastDragon_ru\LaraASP\Core\Application\ContainerResolver;
use LastDragon_ru\LaraASP\GraphQL\Package\TestCase;
use Nuwave\Lighthouse\Execution\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\DisableReturnValueGenerationForTestDoubles;
use stdClass;
use Throwable;

use function sprintf;

/**
 * @internal
 */
#[CoversClass(Method::class)]
#[DisableReturnValueGenerationForTestDoubles]
final class MethodTest extends TestCase {
    // <editor-fold desc="Tests">
    // =========================================================================
    /**
     * @param non-empty-string $class
     * @param non-empty-string $method
     */
    #[DataProvider('dataProviderPropertyType')]
    public function testPropertyType(?string $expected, string $class, string $method): void {
        // @phpstan-ignore argument.type (for test)
        self::assertSame($expected, (new Method(self::createStub(ContainerResolver::class), $class, $method))->type);
    }

    /**
     * @param class-string     $class
     * @param non-empty-string $method
     */
    #[DataProvider('dataProviderInvoke')]
    public function testInvoke(?object $expected, string $class, string $method): void {
        if ($expected instanceof Throwable) {
            $this->expectExceptionObject($expected);
        }

        $container = $this->app()->make(ContainerResolver::class);
        $actual    = (new Method($container, $class, $method))(
            null,
            [],
            self::createStub(GraphQLContext::class),
            self::createStub(ResolveInfo::class),
        );

        self::assertEquals($expected, $actual);
    }
    // </editor-fold>

    // <editor-fold desc="DataProviders">
    // =========================================================================
    /**
     * @return array<string, array{?string, non-empty-string, non-empty-string}>
     */
    public static function dataProviderPropertyType(): array {
        return [
            'resolver'                => [
                stdClass::class,
                ResolverTest__Resolver::class,
                'resolve',
            ],
            'unknown class'           => [
                null,
                'ResolverTest__Resolver',
                'unknown',
            ],
            'unknown method'          => [
                null,
                ResolverTest__Resolver::class,
                'unknown',
            ],
            'private method'          => [
                null,
                ResolverTest__Resolver::class,
                'resolvePrivate',
            ],
            'protected method'        => [
                null,
                ResolverTest__Resolver::class,
                'resolveProtected',
            ],
            'unsupported return type' => [
                null,
                ResolverTest__Resolver::class,
                'resolveUnion',
            ],
        ];
    }

    /**
     * @return array<string, array{?object, class-string, non-empty-string}>
     */
    public static function dataProviderInvoke(): array {
        return [
            'resolver'       => [
                new stdClass(),
                ResolverTest__Resolver::class,
                'resolve',
            ],
            'unknown method' => [
                new Error(
                    sprintf(
                        'Call to undefined method %s::%s',
                        ResolverTest__Resolver::class,
                        'unknown()',
                    ),
                ),
                ResolverTest__Resolver::class,
                'unknown',
            ],
        ];
    }
    // </editor-fold>
}

// @phpcs:disable PSR1.Classes.ClassDeclaration.MultipleClasses
// @phpcs:disable Squiz.Classes.ValidClassName.NotCamelCaps

/**
 * @internal
 * @noinspection PhpMultipleClassesDeclarationsInOneFile
 */
class ResolverTest__Resolver {
    public function __construct() {
        // empty
    }

    public function resolve(): stdClass {
        return new stdClass();
    }

    public function resolveUnion(): object|int {
        return new stdClass();
    }

    protected function resolveProtected(): object {
        return new stdClass();
    }

    // @phpstan-ignore method.unused (false positive)
    private function resolvePrivate(): object {
        return new stdClass();
    }
}
