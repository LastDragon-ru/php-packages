<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\GraphQL\Stream\Resolvers;

use Exception;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Database\Eloquent\Relations\HasMany as EloquentHasMany;
use LastDragon_ru\LaraASP\Eloquent\Exceptions\PropertyIsNotRelation;
use LastDragon_ru\LaraASP\GraphQL\Package\TestCase;
use Nuwave\Lighthouse\Execution\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\DisableReturnValueGenerationForTestDoubles;
use stdClass;

/**
 * @internal
 */
#[CoversClass(ModelRelation::class)]
#[DisableReturnValueGenerationForTestDoubles]
final class ModelRelationTest extends TestCase {
    // <editor-fold desc="Tests">
    // =========================================================================
    /**
     * @param class-string     $model
     * @param non-empty-string $relation
     */
    #[DataProvider('dataProviderPropertyType')]
    public function testPropertyType(?string $expected, string $model, string $relation): void {
        $actual = (new ModelRelation($model, $relation))->type; // @phpstan-ignore argument.type (for test)

        self::assertSame($expected, $actual);
    }

    /**
     * @param class-string<EloquentModel> $model
     * @param non-empty-string            $relation
     */
    #[DataProvider('dataProviderInvoke')]
    public function testInvoke(Exception|string|null $expected, mixed $root, string $model, string $relation): void {
        if ($expected instanceof Exception) {
            $this->expectExceptionObject($expected);
        }

        $actual = (new ModelRelation($model, $relation))(
            $root,
            [],
            self::createStub(GraphQLContext::class),
            self::createStub(ResolveInfo::class),
        );

        if ($expected !== null) {
            self::assertInstanceOf(EloquentBuilder::class, $actual);
            self::assertSame($expected, $actual->getModel()::class);
        } else {
            self::assertNull($actual);
        }
    }
    // </editor-fold>

    // <editor-fold desc="DataProviders">
    // =========================================================================
    /**
     * @return array<string, array{?string, class-string, non-empty-string}>
     */
    public static function dataProviderPropertyType(): array {
        return [
            'relation'       => [
                ModelRelationTest_Builder::class,
                ModelRelationTest_Model::class,
                'children',
            ],
            'not a model'    => [
                null,
                self::class,
                'unknown',
            ],
            'not a relation' => [
                null,
                ModelRelationTest_Model::class,
                'unknown',
            ],
        ];
    }

    /**
     * @return array<string, array{Exception|string|null, mixed, class-string<EloquentModel>, non-empty-string}>
     */
    public static function dataProviderInvoke(): array {
        return [
            'relation'               => [
                ModelRelationTest_ModelChild::class,
                new ModelRelationTest_Model(),
                ModelRelationTest_Model::class,
                'children',
            ],
            'not a relation'         => [
                new PropertyIsNotRelation(new ModelRelationTest_Model(), 'unknown'),
                new ModelRelationTest_Model(),
                ModelRelationTest_Model::class,
                'unknown',
            ],
            '$root is `null`'        => [
                null,
                null,
                ModelRelationTest_Model::class,
                'unknown',
            ],
            '$root is `scalar`'      => [
                null,
                123,
                ModelRelationTest_Model::class,
                'unknown',
            ],
            '$root is `object`'      => [
                null,
                new stdClass(),
                ModelRelationTest_Model::class,
                'unknown',
            ],
            '$root is another model' => [
                null,
                new stdClass(),
                ModelRelationTest_ModelChild::class,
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
class ModelRelationTest_Model extends EloquentModel {
    /**
     * @return EloquentHasMany<ModelRelationTest_ModelChild, covariant EloquentModel>
     */
    public function children(): EloquentHasMany {
        return $this
            ->hasMany(ModelRelationTest_ModelChild::class, 'foreignKey', 'localKey');
    }
}

/**
 * @internal
 * @noinspection PhpMultipleClassesDeclarationsInOneFile
 */
class ModelRelationTest_ModelChild extends EloquentModel {
    #[Override]
    public static function query() {
        return new ModelRelationTest_Builder(parent::query()->toBase());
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
class ModelRelationTest_Builder extends EloquentBuilder {
    // empty
}
