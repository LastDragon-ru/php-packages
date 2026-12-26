<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\GraphQL\Stream\Resolvers;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use LastDragon_ru\LaraASP\GraphQL\Package\TestCase;
use Nuwave\Lighthouse\Execution\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DisableReturnValueGenerationForTestDoubles;

/**
 * @internal
 */
#[CoversClass(Model::class)]
#[DisableReturnValueGenerationForTestDoubles]
final class ModelTest extends TestCase {
    public function testPropertyType(): void {
        self::assertSame(ModelTest_Builder::class, (new Model(ModelTest_Model::class))->type);
        self::assertNull((new Model(self::class))->type); // @phpstan-ignore argument.type (for test)
    }

    public function testInvoke(): void {
        $query = (new Model(ModelTest_Model::class))(
            null,
            [],
            self::createStub(GraphQLContext::class),
            self::createStub(ResolveInfo::class),
        );

        self::assertSame(ModelTest_Builder::class, $query::class);
    }
}

// @phpcs:disable PSR1.Classes.ClassDeclaration.MultipleClasses
// @phpcs:disable Squiz.Classes.ValidClassName.NotCamelCaps

/**
 * @internal
 * @noinspection PhpMultipleClassesDeclarationsInOneFile
 */
class ModelTest_Model extends EloquentModel {
    #[Override]
    public static function query() {
        return new ModelTest_Builder(parent::query()->toBase());
    }
}

/**
 * @internal
 * @noinspection PhpMultipleClassesDeclarationsInOneFile
 *
 * @template TModel of EloquentModel
 *
 * @extends EloquentBuilder<TModel>
 */
class ModelTest_Builder extends EloquentBuilder {
    // empty
}
