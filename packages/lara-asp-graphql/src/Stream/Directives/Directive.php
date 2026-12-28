<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\GraphQL\Stream\Directives;

use AssertionError;
use GraphQL\Language\AST\FieldDefinitionNode;
use GraphQL\Language\AST\InterfaceTypeDefinitionNode;
use GraphQL\Language\AST\ObjectTypeDefinitionNode;
use GraphQL\Language\AST\TypeDefinitionNode;
use GraphQL\Language\Parser;
use GraphQL\Type\Definition\HasFieldsType;
use GraphQL\Type\Definition\Type;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Database\Eloquent\Relations\Relation as EloquentRelation;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Laravel\Scout\Builder as ScoutBuilder;
use LastDragon_ru\LaraASP\Core\Application\ContainerResolver;
use LastDragon_ru\LaraASP\Core\Utils\Cast;
use LastDragon_ru\LaraASP\Eloquent\ModelHelper;
use LastDragon_ru\LaraASP\GraphQL\Builder\BuilderInfo;
use LastDragon_ru\LaraASP\GraphQL\Builder\BuilderInfoDetector;
use LastDragon_ru\LaraASP\GraphQL\Builder\Context;
use LastDragon_ru\LaraASP\GraphQL\Builder\Contracts\BuilderInfoProvider;
use LastDragon_ru\LaraASP\GraphQL\Builder\Contracts\Enhancer;
use LastDragon_ru\LaraASP\GraphQL\Builder\Contracts\TypeSource;
use LastDragon_ru\LaraASP\GraphQL\Builder\ManipulatorFactory;
use LastDragon_ru\LaraASP\GraphQL\Builder\Sources\InterfaceFieldArgumentSource;
use LastDragon_ru\LaraASP\GraphQL\Builder\Sources\InterfaceFieldSource;
use LastDragon_ru\LaraASP\GraphQL\Builder\Sources\ObjectFieldArgumentSource;
use LastDragon_ru\LaraASP\GraphQL\Builder\Sources\ObjectFieldSource;
use LastDragon_ru\LaraASP\GraphQL\Builder\Sources\ObjectSource;
use LastDragon_ru\LaraASP\GraphQL\Builder\Traits\WithSource;
use LastDragon_ru\LaraASP\GraphQL\Package;
use LastDragon_ru\LaraASP\GraphQL\PackageConfig;
use LastDragon_ru\LaraASP\GraphQL\SearchBy\Definitions\SearchByDirective;
use LastDragon_ru\LaraASP\GraphQL\SortBy\Definitions\SortByDirective;
use LastDragon_ru\LaraASP\GraphQL\Stream\Contracts\FieldArgumentDirective;
use LastDragon_ru\LaraASP\GraphQL\Stream\Contracts\StreamFactory;
use LastDragon_ru\LaraASP\GraphQL\Stream\Definitions\StreamLimitDirective;
use LastDragon_ru\LaraASP\GraphQL\Stream\Definitions\StreamOffsetDirective;
use LastDragon_ru\LaraASP\GraphQL\Stream\Exceptions\ArgumentMissed;
use LastDragon_ru\LaraASP\GraphQL\Stream\Exceptions\BuilderInvalid;
use LastDragon_ru\LaraASP\GraphQL\Stream\Exceptions\BuilderUnsupported;
use LastDragon_ru\LaraASP\GraphQL\Stream\Exceptions\Client\ArgumentsMutuallyExclusive;
use LastDragon_ru\LaraASP\GraphQL\Stream\Exceptions\FieldIsNotList;
use LastDragon_ru\LaraASP\GraphQL\Stream\Exceptions\FieldIsSubscription;
use LastDragon_ru\LaraASP\GraphQL\Stream\Exceptions\FieldIsUnion;
use LastDragon_ru\LaraASP\GraphQL\Stream\Exceptions\KeyUnknown;
use LastDragon_ru\LaraASP\GraphQL\Stream\Exceptions\ResolverUnknown;
use LastDragon_ru\LaraASP\GraphQL\Stream\Resolvers\Method;
use LastDragon_ru\LaraASP\GraphQL\Stream\Resolvers\Model;
use LastDragon_ru\LaraASP\GraphQL\Stream\Resolvers\ModelRelation;
use LastDragon_ru\LaraASP\GraphQL\Stream\Resolvers\Resolver;
use LastDragon_ru\LaraASP\GraphQL\Stream\StreamValue;
use LastDragon_ru\LaraASP\GraphQL\Stream\Types\Stream as StreamType;
use LastDragon_ru\LaraASP\GraphQL\Utils\AstManipulator;
use Nuwave\Lighthouse\Exceptions\DefinitionException;
use Nuwave\Lighthouse\Execution\ResolveInfo;
use Nuwave\Lighthouse\Schema\AST\DocumentAST;
use Nuwave\Lighthouse\Schema\DirectiveLocator;
use Nuwave\Lighthouse\Schema\Directives\BaseDirective;
use Nuwave\Lighthouse\Schema\Directives\ModelDirective;
use Nuwave\Lighthouse\Schema\Directives\RenameDirective;
use Nuwave\Lighthouse\Schema\ResolverProvider;
use Nuwave\Lighthouse\Schema\RootType;
use Nuwave\Lighthouse\Schema\Values\FieldValue;
use Nuwave\Lighthouse\Schema\Values\TypeValue;
use Nuwave\Lighthouse\Scout\ScoutEnhancer;
use Nuwave\Lighthouse\Scout\SearchDirective;
use Nuwave\Lighthouse\Support\Contracts\Directive as DirectiveContract;
use Nuwave\Lighthouse\Support\Contracts\FieldManipulator;
use Nuwave\Lighthouse\Support\Contracts\FieldResolver;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Nuwave\Lighthouse\Support\Contracts\ProvidesResolver;
use Nuwave\Lighthouse\Validation\ValidateDirective;
use Override;

use function array_first;
use function array_key_exists;
use function array_key_first;
use function count;
use function gettype;
use function is_a;
use function is_array;
use function is_int;
use function is_string;
use function uksort;

/**
 * @phpstan-import-type ArgumentValue from AstManipulator
 */
class Directive extends BaseDirective implements FieldResolver, FieldManipulator, BuilderInfoProvider {
    use WithSource;

    final public const string Name          = 'Stream';
    final public const string Settings      = Package::Name.'.stream';
    final public const string ArgSearchable = 'searchable';
    final public const string ArgSortable   = 'sortable';
    final public const string ArgResolver   = 'resolver';
    final public const string ArgLimit      = 'limit';
    final public const string ArgKey        = 'key';

    /**
     * @param StreamFactory<object> $streamFactory
     */
    public function __construct(
        protected readonly ContainerResolver $container,
        protected readonly PackageConfig $config,
        protected readonly BuilderInfoDetector $detector,
        protected readonly StreamFactory $streamFactory,
        protected readonly StreamType $streamType,
        protected readonly ProvidesResolver $provider,
        protected readonly ManipulatorFactory $manipulatorFactory,
    ) {
        // empty
    }

    // <editor-fold desc="Directive">
    // =========================================================================
    #[Override]
    public static function definition(): string {
        $name          = DirectiveLocator::directiveName(static::class);
        $type          = self::Name;
        $argSearchable = self::ArgSearchable;
        $argSortable   = self::ArgSortable;
        $argResolver   = self::ArgResolver;
        $argLimit      = self::ArgLimit;
        $argKey        = self::ArgKey;

        return <<<GRAPHQL
            """
            Splits list of items into the chunks and returns one chunk specified
            by an offset or a cursor.
            """
            directive @{$name}(
                """
                Overrides default searchable status.
                """
                {$argSearchable}: Boolean

                """
                Overrides default sortable status.
                """
                {$argSortable}: Boolean

                """
                Overrides default source. Useful if the standard detection
                algorithm doesn't fit/work.
                """
                {$argResolver}: {$type}Resolver

                """
                Overrides default limit.
                """
                {$argLimit}: Int

                """
                Overrides default unique key. Useful if the standard detection
                algorithm doesn't fit/work. By default, the directive will use
                the name of field with `ID!` type.
                """
                {$argKey}: String
            ) on FIELD_DEFINITION

            """
            Explicit resolver. Only one of fields allowed.
            """
            input {$type}Resolver {
                model:    {$type}ResolverModel
                relation: {$type}ResolverModelRelation
                resolver: {$type}ResolverResolver
            }

            input {$type}ResolverModel {
                """
                The class name of the model to query.
                """
                model: String!
            }

            input {$type}ResolverModelRelation {
                """
                The class name of the model to query.
                """
                model: String!

                """
                By default, match with the field name.
                """
                relation: String
            }

            input {$type}ResolverResolver {
                class: String!
                method: String
            }
        GRAPHQL;
    }
    //</editor-fold>

    // <editor-fold desc="FieldManipulator">
    // =========================================================================
    #[Override]
    public function manipulateFieldDefinition(
        DocumentAST &$documentAST,
        FieldDefinitionNode &$fieldDefinition,
        ObjectTypeDefinitionNode|InterfaceTypeDefinitionNode &$parentType,
    ): void {
        // Prepare
        $manipulator = $this->manipulatorFactory->create($documentAST);
        $source      = $this->getFieldSource($manipulator, $parentType, $fieldDefinition);
        $config      = $this->config->getInstance();

        // Updated?
        if ($this->streamType->is($source->getTypeName())) {
            return;
        }

        // Subscription?
        if ($source->getParent()->getTypeName() === RootType::SUBSCRIPTION) {
            throw new FieldIsSubscription($source);
        }

        // Field is a list?
        if (!$source->isList()) {
            throw new FieldIsNotList($source);
        }

        // Union?
        if ($source->isUnion()) {
            throw new FieldIsUnion($source);
        }

        // Builder?
        $resolver = $this->getArgResolver();

        if ($resolver === null) {
            $resolver = $this->getDefaultResolver($manipulator, $source);

            $this->addArgument(
                $manipulator,
                self::ArgResolver,
                match (true) {
                    default                            => null,
                    $resolver instanceof Model         => [
                        'model' => [
                            'model' => $resolver->model,
                        ],
                    ],
                    $resolver instanceof ModelRelation => [
                        'relation' => [
                            'model'    => $resolver->model,
                            'relation' => $resolver->relation,
                        ],
                    ],
                    $resolver instanceof Method        => [
                        'resolver' => [
                            'class'  => $resolver->class,
                            'method' => $resolver->method,
                        ],
                    ],
                },
            );
        }

        if ($resolver === null) {
            throw new ResolverUnknown($source);
        }

        $this->detector->getFieldBuilderInfo($documentAST, $parentType, $fieldDefinition);

        // Searchable?
        $searchable = Cast::toBool($this->directiveArgValue(self::ArgSearchable) ?? $config->stream->search->enabled);

        if ($searchable) {
            $this->addFieldArgument(
                $manipulator,
                $source,
                SearchByDirective::class,
                $config->stream->search->name,
                $manipulator::Placeholder,
            );
        }

        // Sortable?
        $sortable = Cast::toBool($this->directiveArgValue(self::ArgSortable) ?? $config->stream->sort->enabled);

        if ($sortable) {
            $this->addFieldArgument(
                $manipulator,
                $source,
                SortByDirective::class,
                $config->stream->sort->name,
                $manipulator::Placeholder,
            );
        }

        // Limit
        $limit = $this->getArgLimit();

        $this->addFieldArgument(
            $manipulator,
            $source,
            StreamLimitDirective::class,
            $config->stream->limit->name,
            $manipulator::Placeholder,
            null,
            $limit !== null
                ? [StreamLimitDirective::ArgDefault => $limit]
                : [],
        );

        // Offset
        $this->addFieldArgument(
            $manipulator,
            $source,
            StreamOffsetDirective::class,
            $config->stream->offset->name,
            $manipulator::Placeholder,
        );

        // @validate (required to validation)
        $manipulator->addDirective(
            $fieldDefinition,
            ValidateDirective::class,
        );

        // Update type
        $type = $manipulator->getType(StreamType::class, $source, new Context());
        $type = Parser::typeReference("{$type}!");

        $manipulator->setFieldType(
            $parentType,
            $fieldDefinition,
            $type,
        );

        // Key? (required)
        $key = $this->getArgKey();

        if ($key === null) {
            $key = $this->getDefaultKey($manipulator, $source);

            $this->addArgument(
                $manipulator,
                self::ArgKey,
                $key,
            );
        }

        if ($key === null) {
            throw new KeyUnknown($source);
        }
    }

    /**
     * @param ArgumentValue $value
     */
    private function addArgument(AstManipulator $manipulator, string $name, mixed $value): void {
        $directive = $manipulator->getDirectiveNode($this);

        if ($directive !== null) {
            $manipulator->setArgument($directive, $name, $value);
        }
    }

    /**
     * @param class-string<DirectiveContract> $directive
     * @param ArgumentValue                   $value
     * @param array<string, ArgumentValue>    $arguments
     */
    private function addFieldArgument(
        AstManipulator $manipulator,
        ObjectFieldSource|InterfaceFieldSource $field,
        string $directive,
        string $name,
        string $type,
        mixed $value = null,
        array $arguments = [],
    ): void {
        // Arguments with directive already exists?
        $argument = $manipulator->findArgument(
            $field->getField(),
            static function (mixed $argument) use ($manipulator, $directive): bool {
                return $manipulator->getDirective($argument, $directive) !== null;
            },
        );

        if ($argument !== null && $arguments !== []) {
            $directiveNode = $manipulator->getDirective($argument, $directive);
            $directiveNode = $directiveNode !== null
                ? $manipulator->getDirectiveNode($directiveNode)
                : null;

            if ($directiveNode !== null) {
                foreach ($arguments as $argName => $argValue) {
                    $manipulator->setArgument($directiveNode, $argName, $argValue);
                }
            }
        }

        if ($argument !== null && !$manipulator->isDeprecated($argument)) {
            return;
        }

        // Nope
        $manipulator->addDirective(
            $manipulator->addArgument($field->getObject(), $field->getField(), $name, $type, $value),
            $directive,
            $arguments,
        );
    }
    // </editor-fold>

    // <editor-fold desc="BuilderInfoProvider">
    // =========================================================================
    #[Override]
    public function getBuilderInfo(TypeSource $source): ?BuilderInfo {
        // Field?
        $field = null;

        if ($source instanceof ObjectFieldArgumentSource || $source instanceof InterfaceFieldArgumentSource) {
            $field = $source->getParent();
        } elseif ($source instanceof ObjectFieldSource || $source instanceof InterfaceFieldSource) {
            $field = $source;
        } else {
            // empty
        }

        if ($field === null) {
            return null;
        }

        // Resolver?
        $resolver = $this->getArgResolver();

        if ($resolver === null) {
            return null;
        }

        // Type
        $type = $resolver->type;

        if ($type === null) {
            return null;
        }

        // Scout?
        if (!is_a($type, ScoutBuilder::class, true)) {
            $scout = $field->hasArgument(
                static function (mixed $argument, AstManipulator $manipulator): bool {
                    return $manipulator->getDirective($argument, SearchDirective::class) !== null;
                },
            );

            if ($scout) {
                /** @see ScoutEnhancer */
                $type = is_a($type, EloquentBuilder::class, true)
                    ? ScoutBuilder::class
                    : null;
            }
        }

        // Not supported?
        if ($type !== null && !$this->streamFactory->isSupported($type)) {
            throw new BuilderUnsupported($source, $type);
        }

        if ($type !== null) {
            $type = BuilderInfo::create($type);
        }

        return $type;
    }
    // </editor-fold>

    // <editor-fold desc="FieldResolver">
    // =========================================================================
    /**
     * @return callable(mixed, array<string, mixed>, GraphQLContext, ResolveInfo): StreamValue
     */
    #[Override]
    public function resolveField(FieldValue $fieldValue): callable {
        return function (mixed $root, array $args, GraphQLContext $context, ResolveInfo $info): StreamValue {
            // Offset
            $manipulator = $this->manipulatorFactory->create(new DocumentAST());
            $source      = (new ObjectSource($manipulator, $info->parentType))->getField($info->fieldDefinition);
            $offset      = $this->getFieldValue(StreamOffsetDirective::class, $manipulator, $source, $info, $args);

            // Builder
            $resolver = $this->getArgResolver();
            $builder  = $resolver !== null
                ? $resolver($root, $args, $context, $info)
                : null;
            $builder  = $builder !== null
                ? $this->getBuilder($builder, $root, $args, $context, $info)
                : null;

            if ($builder === null) {
                throw new BuilderInvalid($source, gettype($builder));
            } elseif (!$this->streamFactory->isSupported($builder)) {
                throw new BuilderUnsupported($source, $builder::class);
            } else {
                // ok
            }

            // Stream
            $key    = $this->getArgKey() ?? 'id';
            $limit  = $this->getFieldValue(StreamLimitDirective::class, $manipulator, $source, $info, $args);
            $stream = $this->streamFactory->create($builder, $key, $limit, $offset);
            $stream = new StreamValue($stream);

            return $stream;
        };
    }

    /**
     * @param array<string, mixed> $args
     */
    protected function getBuilder(
        object $builder,
        mixed $root,
        array $args,
        GraphQLContext $context,
        ResolveInfo $info,
    ): object {
        // Scout?
        if ($builder instanceof EloquentBuilder) {
            $enhancer = new class ($info->argumentSet, $builder) extends ScoutEnhancer {
                /**
                 * @return ScoutBuilder<EloquentModel>
                 */
                #[Override]
                public function enhanceEloquentBuilder(): ScoutBuilder {
                    return parent::enhanceEloquentBuilder();
                }
            };

            if ($enhancer->canEnhanceBuilder()) {
                $builder = $enhancer->enhanceEloquentBuilder();
            }
        }

        // Lighthouse's enhancer is slower because it processes all nested fields
        // of the input value, and then we need to recreate Argument from the
        // plain value. So we are skipping it if possible.
        $lighthouse = false;
        $filter     = static function (object $directive): bool {
            return !($directive instanceof Enhancer)
                && !($directive instanceof Offset)
                && !($directive instanceof Limit)
                && !($directive instanceof SearchDirective);
        };

        foreach ($info->argumentSet->arguments as $argument) {
            if ($argument->directives->contains(static fn ($directive) => !$filter($directive))) {
                foreach ($argument->directives as $directive) {
                    if ($directive instanceof Enhancer) {
                        $builder = $directive->enhance($builder, $argument);
                    }
                }
            } else {
                $lighthouse = true;
            }
        }

        // Not possible?
        if (
            $lighthouse
            && (
                $builder instanceof EloquentBuilder
                || $builder instanceof EloquentRelation
                || $builder instanceof QueryBuilder
                || $builder instanceof ScoutBuilder
            )
        ) {
            $builder = $info->enhanceBuilder($builder, [], $root, $args, $context, $info, $filter);
        }

        // Return
        return $builder;
    }
    // </editor-fold>

    // <editor-fold desc="Arguments">
    // =========================================================================
    /**
     * @return ?non-empty-string
     */
    protected function getArgKey(): ?string {
        $key = $this->directiveArgValue(self::ArgKey);
        $key = is_string($key) && $key !== ''
            ? $key
            : null;

        return $key;
    }

    protected function getArgResolver(): ?Resolver {
        /** @var ?array{
         *     model?:    array{model: class-string<EloquentModel>},
         *     relation?: array{model: class-string<EloquentModel>, relation: ?non-empty-string},
         *     resolver?: array{class: class-string, method: ?non-empty-string},
         *     } $value
         */
        $value    = $this->directiveArgValue(self::ArgResolver);
        $resolver = null;

        if (!is_array($value) || count($value) > 1) {
            return null;
        }

        if (isset($value['model'])) {
            $resolver = new Model($value['model']['model']);
        } elseif (isset($value['relation'])) {
            $relation = $value['relation']['relation'] ?? $this->definitionNode->name->value ?? '';
            $resolver = $relation !== ''
                ? new ModelRelation($value['relation']['model'], $relation)
                : null;
        } elseif (isset($value['resolver'])) {
            $resolver = new Method(
                $this->container,
                $value['resolver']['class'],
                $value['resolver']['method'] ?? '__invoke',
            );
        } else {
            // empty
        }

        return $resolver;
    }

    /**
     * @return ?positive-int
     */
    protected function getArgLimit(): ?int {
        $limit = $this->directiveArgValue(self::ArgLimit);
        $limit = is_int($limit) && $limit > 0 ? $limit : null;

        return $limit;
    }

    /**
     * @template T
     *
     * @param class-string<DirectiveContract&FieldArgumentDirective<T>> $directive
     * @param array<string, mixed>                                      $args
     *
     * @return T
     */
    protected function getFieldValue(
        string $directive,
        AstManipulator $manipulator,
        ObjectFieldSource $source,
        ResolveInfo $info,
        array $args,
    ): mixed {
        // Collect
        $arguments = $manipulator->findArguments($source->getField(), static fn (): bool => true);
        $instances = [];
        $values    = [];

        foreach ($arguments as $name => $argument) {
            // Directive?
            $instance = $manipulator->getDirective($argument, $directive);

            if ($instance === null) {
                continue;
            }

            // Value
            $instances[$name] = $instance;

            if (array_key_exists($name, $args)) {
                $values[] = $name;
            }
        }

        // Value
        if (count($values) > 1) {
            throw new ArgumentsMutuallyExclusive($source, $values);
        } elseif (count($instances) === 0) {
            throw new ArgumentMissed($source, $directive);
        } elseif (count($values) === 1) {
            $argument = array_first($values);
            $instance = $instances[$argument];
        } else {
            uksort($instances, static function (mixed $a, mixed $b) use ($manipulator, $arguments): int {
                return $manipulator->isDeprecated($arguments[$a]) <=> $manipulator->isDeprecated($arguments[$b]);
            });

            $argument = array_key_first($instances);
            $instance = $instances[$argument];
        }

        return $instance->getFieldArgumentValue($info, $args[$argument] ?? null);
    }
    //</editor-fold>

    // <editor-fold desc="Defaults">
    // =========================================================================
    /**
     * @return ?non-empty-string
     */
    protected function getDefaultKey(
        AstManipulator $manipulator,
        ObjectFieldSource|InterfaceFieldSource $source,
    ): ?string {
        // Search for field with `ID!` type
        $type  = $source->getTypeName();
        $type  = $manipulator->getTypeDefinition($type);
        $field = null;

        if (
            $type instanceof HasFieldsType
            || $type instanceof InterfaceTypeDefinitionNode
            || $type instanceof ObjectTypeDefinitionNode
        ) {
            $field = $manipulator->findField($type, static function ($field) use ($manipulator): bool {
                return !$manipulator->isList($field)
                    && !$manipulator->isNullable($field)
                    && $manipulator->getTypeName($field) === Type::ID;
            });
        }

        // Key
        $key = null;

        if ($field !== null) {
            $rename = $manipulator->getDirective($field, RenameDirective::class);
            $key    = $rename?->attributeArgValue() ?? $manipulator->getName($field);
        }

        // Empty?
        if ($key === '') {
            $key = null;
        }

        // Return
        return $key;
    }

    protected function getDefaultResolver(
        AstManipulator $manipulator,
        ObjectFieldSource|InterfaceFieldSource $source,
    ): ?Resolver {
        // Model?
        $parent   = $source->getParent();
        $resolver = $parent->isRoot()
            ? $this->getDefaultResolverModel($manipulator, $source->getTypeName())
            : $this->getDefaultResolverModelRelation($manipulator, $parent->getTypeName(), $source->getName());

        // Resolver?
        if ($resolver === null) {
            $resolver = $this->getDefaultResolverMethod($manipulator, $source);
        }

        // Return
        return $resolver;
    }

    private function getDefaultResolverModel(AstManipulator $manipulator, string $model): ?Model {
        // Renamed?
        $directive = $manipulator->getDirective($manipulator->getTypeDefinition($model), ModelDirective::class);
        $renamed   = $directive?->directiveArgValue('class');

        if (is_string($renamed) && $renamed !== '') {
            $model = $renamed;
        }

        // Search
        $resolver = null;

        try {
            $resolver = new Model($this->namespaceModelClass($model));
        } catch (AssertionError | DefinitionException) {
            // skip
        }

        // Return
        return $resolver;
    }

    private function getDefaultResolverModelRelation(
        AstManipulator $manipulator,
        string $model,
        string $relation,
    ): ?ModelRelation {
        $model    = $this->getDefaultResolverModel($manipulator, $model);
        $resolver = $model !== null && $relation !== '' && (new ModelHelper($model->model))->isRelation($relation)
            ? new ModelRelation($model->model, $relation)
            : null;

        return $resolver;
    }

    private function getDefaultResolverMethod(
        AstManipulator $manipulator,
        ObjectFieldSource|InterfaceFieldSource $source,
    ): ?Method {
        // Only default Lighthouse resolver resolution is supported.
        if (!($this->provider instanceof ResolverProvider)) {
            return null;
        }

        // If $field/$object is not a Node it is not possible to define the method.
        $field  = $source->getField();
        $object = $source->getObject();

        if (!($field instanceof FieldDefinitionNode) || !($object instanceof TypeDefinitionNode)) {
            return null;
        }

        // Find
        $helper   = new class($this->provider) extends ResolverProvider {
            public function __construct(
                protected readonly ResolverProvider $provider,
            ) {
                // empty
            }

            #[Override]
            public function findResolverClass(FieldValue $fieldValue, string $methodName): ?string {
                return $this->provider->findResolverClass($fieldValue, $methodName);
            }
        };
        $method   = '__invoke';
        $value    = new FieldValue(new TypeValue($object, $manipulator->getDocument()), $field);
        $class    = $helper->findResolverClass($value, $method);
        $resolver = $class !== null
            ? new Method($this->container, $class, $method)
            : null;

        // Return
        return $resolver;
    }
    //</editor-fold>
}
