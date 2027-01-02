# Upgrade Guide

[include:file]: ../../docs/Shared/Upgrade.md
[//]: # (start: preprocess/aa9fc458898c7c1c)
[//]: # (warning: Generated automatically. Do not edit.)

## Instructions

1. Determine the current version (`composer info ...`)
2. Choose the wanted version
3. Follow the instructions
4. ??????
5. PROFIT

For example, if the current version is `2.x` and you want to migrate to `5.x`, you need to perform all steps in the following order:

* "Upgrade from v2"
* "Upgrade from v3"
* "Upgrade from v4"

Please also see [changelog](https://github.com/LastDragon-ru/php-packages/releases) to find all changes.

## Legend

| 🤝 | Backward-compatible change. Please note that although you can ignore it now, it will become mandatory in the future. |
|:--:|:--------------------------------------------------------------------------------------------------------------------|

[//]: # (end: preprocess/aa9fc458898c7c1c)

## Tips

> [!TIP]
>
> Maybe a good idea to add a test (at least) with [`Assertions::assertGraphQLSchemaEquals()`][code-links/2b084802cce4981b] assertion before the upgrade 🤗

## Upgrade from v11

[include:file]: ../../docs/Shared/Upgrade/Lara/FromV11.md
[//]: # (start: preprocess/246ef673707afbcc)
[//]: # (warning: Generated automatically. Do not edit.)

* [ ] PHP 8.4 is not supported anymore. Migrate to the newer version.

[//]: # (end: preprocess/246ef673707afbcc)

# Upgrade from v10

[include:file]: ../../docs/Shared/Upgrade/Lara/FromV10.md
[//]: # (start: preprocess/af40e93013b9e0a1)
[//]: # (warning: Generated automatically. Do not edit.)

* [ ] PHP 8.3 is not supported anymore. Migrate to the newer version.

* [ ] Laravel v12 is not supported anymore. Migrate to the newer version.

[//]: # (end: preprocess/af40e93013b9e0a1)

* [ ] Laravel Scout v10 is not supported anymore. Migrate to the newer version.

# Upgrade from v9

* [ ] Assertions for PHPUnit extracted into [`lastdragon-ru/lara-asp-graphql-testing`](../lara-asp-graphql-testing/README.md) package (class names changed a bit). Please also note that `\SplFileInfo` cannot be used with them anymore.

# Upgrade from v7

[include:file]: ../../docs/Shared/Upgrade/FromV7.md
[//]: # (start: preprocess/c45228918cc92f69)
[//]: # (warning: Generated automatically. Do not edit.)

* [ ] PHP 8.2 is not supported anymore. Migrate to the newer version.
* [ ] Laravel v10 is not supported anymore. Migrate to the newer version.

[//]: # (end: preprocess/c45228918cc92f69)

* [ ] If you are still using `💀\LastDragon_ru\LaraASP\GraphQL\Builder\Contracts\Scout\FieldResolver`, use [`BuilderFieldResolver`][code-links/372c362d9f824e7f] instead.

* [ ] If you are still using `💀\LastDragon_ru\LaraASP\GraphQL\Builder\Property`, use [`Field`][code-links/2cd9d43238896ed8] instead.

* [ ] Directive `@searchByOperators` removed, the `@searchByExtendOperators` should be used instead of it.

* [ ] Directive `@searchByOperatorRelation` removed, the `@searchByOperatorRelationship` should be used instead of it.

* [ ] `@searchBy`/`@sortBy` do not provide implementations to restore the old v5 query syntax anymore (without `field` in the root type).

* [ ] Deprecated enum fields are removed (`SortByTypeDirection { asc, desc }`, `SearchByTypeFlag { yes }`, `SortByTypeFlag { yes }`).

# Upgrade from v6

## General

[include:file]: ../../docs/Shared/Upgrade/FromV6.md
[//]: # (start: preprocess/9679e76379216855)
[//]: # (warning: Generated automatically. Do not edit.)

* [ ] PHP 8.1 is not supported anymore. Migrate to the newer version.

* [ ] Direct usages of `Container::getInstances()` were replaced by explicit constructor parameters. You may need to update your code accordingly (#151).

[//]: # (end: preprocess/9679e76379216855)

* [ ] Package config now uses objects instead of an array, it is recommended to migrate to the new format. 🤝

* [ ] The [`JsonStringType`][code-links/9ad31c571587f0f4] does not implement [`TypeDefinition`][code-links/3c9ddc100b69df14] anymore. To add the scalar into the Schema, you can use the `@type`/`@scalar` directive, or create a custom implementation of the `TypeDefinition` contract to use with `Builder`/`Manipulator`.

## Tests

* [ ] The following traits required the `app()` method to get access to the Container (#151)
  * [ ] `💀\LastDragon_ru\LaraASP\GraphQL\Testing\GraphQLAssertion`

  ```php
  protected function app(): Application {
      return $this->app;
  }
  ```

* [ ] `💀\LastDragon_ru\LaraASP\GraphQL\Testing\GraphQLAssertion` methods updated to allow `null` for `$message` argument.

## API

This section is relevant only if you are extending the package. Please review and update your code (only the most significant changes are listed):

* [ ] [`TypeDefinition::getTypeDefinition()`][code-links/ac7acd6cc65a080d] return type changed.

* [ ] `💀\LastDragon_ru\LaraASP\GraphQL\Builder\Traits\WithManipulator` removed, create instance by hand instead (reason #151).

* [ ] Use [`PackageProvider`][code-links/5a85dae192df8d40] instead of `💀\LastDragon_ru\LaraASP\GraphQL\Provider`.

# Upgrade from v5

## General

[include:file]: ../../docs/Shared/Upgrade/FromV5.md
[//]: # (start: preprocess/2e85dad2b0618274)
[//]: # (warning: Generated automatically. Do not edit.)

* [ ] Laravel v9 is not supported anymore. Migrate to the newer version.

[//]: # (end: preprocess/2e85dad2b0618274)

* [ ] [Input type auto-generation](README.md#input-type-auto-generation) reworked and may include more/fewer fields. Please check the documentation and update the schema if needed.

## `@searchBy`

* [ ] `enum SearchByTypeFlag { yes }` => `enum SearchByTypeFlag { Yes }`. 🤝

* [ ] `@searchByOperators` => `@searchByExtendOperators`. 🤝

* [ ] `@searchByOperatorRelation` => `@searchByOperatorRelationship` (and class too; generated types will be named as `SearchByRelationship*` instead of `SearchByComplex*`). 🤝

* [ ] `💀\LastDragon_ru\LaraASP\GraphQL\SearchBy\Operators::Condition` => [`\LastDragon_ru\LaraASP\GraphQL\SearchBy\Operators::Object`][code-links/5f93528c6eb9dc8f].

* [ ] Scalars to add operators were renamed

  * [ ] `SearchByCondition` => `SearchByOperatorsObject`

  * [ ] `SearchByNull` => `SearchByOperatorsNull`

  * [ ] `SearchByExtra` => `SearchByOperatorsExtra`

  * [ ] `SearchByNumber` => `SearchByOperatorsNumber`

  * [ ] `SearchByEnum` => `SearchByOperatorsEnum`

* [ ] Added the root type that will contain only extra operators and newly added `field` operator. The new query syntax is:

  ```graphql
  query {
      # WHERE name = "LastDragon"
      users(where: {
          field: { name: {equal: "LastDragon"} }
      }) {
          id
      }
  }
  ```

  If you want to use old query syntax, you need:

  1. Add the following bindings into the application provider:

      ```php
      $this->app->bind(
          LastDragon_ru\LaraASP\GraphQL\SearchBy\Types\Condition\Root::class,
          LastDragon_ru\LaraASP\GraphQL\SearchBy\Types\Condition\V5::class,
      );
      $this->app->bind(
          LastDragon_ru\LaraASP\GraphQL\SearchBy\Types\Condition\Condition::class,
          LastDragon_ru\LaraASP\GraphQL\SearchBy\Types\Condition\V5::class,
      );
      ```

  2. Disable [`SearchByOperatorFieldDirective`][code-links/ab92ab72ccf08721] operator to avoid possible conflict with field names (via schema or config)

      ```graphql
      extend scalar SearchByOperatorsDisabled
      @searchByOperatorField
      ```

* [ ] If you define additional operators via `scalar SearchBy*`, use `extend scalar SearchBy*` instead (or you will get a `TypeDefinitionAlreadyDefined` error).

## `@sortBy`

* [ ] `enum SortByTypeFlag { yes }` => `enum SortByTypeFlag { Yes }`. 🤝

* [ ] `enum SortByTypeDirection { asc, desc }` => `enum SortByTypeDirection { Asc, Desc }`. 🤝

* [ ] If you are testing generated queries, you need to update `sort_by_*` alias to `lara_asp_graphql__sort_by__*`.

* [ ] If you are overriding Extra operators, you should add `SortByOperators::Extra` to use the new built-in:

  ```graphql
  extend scalar SortByOperatorsExtra
  @sortByExtendOperators
  @sortByOperatorRandom
  ```

  ```php
  $settings = [
      'sort_by'   => [
          'operators' => [
              SortByOperators::Extra => [
                  SortByOperators::Extra,
                  SortByOperatorRandomDirective::class,
              ],
          ],
      ],
  ];
  ```

* [ ] If you are using `💀\LastDragon_ru\LaraASP\GraphQL\Builder\Contracts\Scout\FieldResolver`, use [`BuilderFieldResolver`][code-links/372c362d9f824e7f] instead. 🤝

* [ ] Added the root type that will contain only extra operators and newly added `field` operator. The new query syntax is:

  ```graphql
  query {
      # ORDER BY user.name ASC, text DESC
      comments(order: [
          {field: {user: {name: asc}}}
          {field: {text: desc}}
      ])
  }
  ```

  If you want to use old query syntax, you need:

  1. Add the following bindings into the application provider:

      ```php
      $this->app->bind(
          LastDragon_ru\LaraASP\GraphQL\SortBy\Types\Clause\Root::class,
          LastDragon_ru\LaraASP\GraphQL\SortBy\Types\Clause\V5::class,
      );
      $this->app->bind(
          LastDragon_ru\LaraASP\GraphQL\SortBy\Types\Clause\Clause::class,
          LastDragon_ru\LaraASP\GraphQL\SortBy\Types\Clause\V5::class,
      );
      ```

  2. Disable [`SortByOperatorFieldDirective`][code-links/b26bb0f7b2034eb1] operator to avoid possible conflict with field names (via schema or config)

      ```graphql
      extend scalar SortByOperatorsDisabled
      @sortByOperatorField
      ```

* [ ] `@sortByOperatorRandom` cannot be added to `FIELD_DEFINITION` anymore.

* [ ] If you define additional operators via `scalar SortBy*`, use `extend scalar SortBy*` instead (or you will get a `TypeDefinitionAlreadyDefined` error).

* [ ] Scalars to add operators were renamed

  * [ ] `SortByExtra` => `SortByOperatorsExtra`

## API

This section is relevant only if you are extending the package. Please review and update your code (only the most significant changes are listed):

* [ ] [`\LastDragon_ru\LaraASP\GraphQL\Builder\Contracts\Operator`][code-links/93c5d66b7f26a3ec] must explicitly implement a concrete [`Scope`][code-links/3972e727bec7c972] (used to filter available directive-operators, previously it was required implicitly).

* [ ] [`Handler`][code-links/69acaf2657f34907]

* [ ] [`\LastDragon_ru\LaraASP\GraphQL\Builder\Contracts\Operator`][code-links/93c5d66b7f26a3ec]

* [ ] [`TypeDefinition`][code-links/3c9ddc100b69df14].

* [ ] [`TypeProvider`][code-links/95d8c0cb57870603]

* [ ] [`TypeSource`][code-links/8462c350ae3f58ec]

* [ ] `💀\LastDragon_ru\LaraASP\GraphQL\Builder\Exceptions\Client\ConditionTooManyProperties` => [`ConditionTooManyFields`][code-links/89331c0547a570ec]

* [ ] `💀\LastDragon_ru\LaraASP\GraphQL\Builder\Exceptions\TypeUnknown` removed

* [ ] `💀\LastDragon_ru\LaraASP\GraphQL\Builder\Property` => [`Field`][code-links/2cd9d43238896ed8]

* [ ] [`Manipulator`][code-links/3027be4084984b5a]

  * [ ] `BuilderInfo` removed. To get a `BuilderInfo` instance within an Operator, the [`Context`][code-links/4da92573cf155b67] should be used instead

    ```php
    $context->get(LastDragon_ru\LaraASP\GraphQL\Builder\Context\HandlerContextBuilderInfo::class)?->value
    ```

  * [ ] `getPlaceholderTypeDefinitionNode()` removed => [`AstManipulator::getOriginType()`][code-links/947cddaaef5e3f1b]

  * [ ] `getTypeOperators()`/`getOperator()` removed. To get operators, the [`Context`][code-links/4da92573cf155b67] should be used instead

    ```php
    $context->get(LastDragon_ru\LaraASP\GraphQL\Builder\Context\HandlerContextOperators::class)?->value
    ```

* [ ] [`HandlerDirective`][code-links/e547fd7224724e03]

* [ ] `💀\LastDragon_ru\LaraASP\GraphQL\Builder\Directives\PropertyDirective` removed

* [ ] [`\LastDragon_ru\LaraASP\GraphQL\Builder\Operators`][code-links/786d31a251fa3c1e]

* [ ] `LastDragon_ru\LaraASP\GraphQL\Builder\Sources\*`

* [ ] `💀\LastDragon_ru\LaraASP\GraphQL\Builder\Traits\PropertyOperator` => [`HandlerOperator`][code-links/e0d23d0df71d20ae]

* [ ] [`InputObject`][code-links/6c3b5e426f3af114]

* [ ] `LastDragon_ru\LaraASP\GraphQL\SortBy\Builders\*` => `LastDragon_ru\LaraASP\GraphQL\SortBy\Sorters\*`

* [ ] `💀\LastDragon_ru\LaraASP\GraphQL\SearchBy\Operators\BaseOperator` => [`\LastDragon_ru\LaraASP\GraphQL\SortBy\Operators\Operator`][code-links/107e39e7d99461b2]

* [ ] `💀\LastDragon_ru\LaraASP\GraphQL\SortBy\Operators\BaseOperator` => [`\LastDragon_ru\LaraASP\GraphQL\SortBy\Operators\Operator`][code-links/107e39e7d99461b2]

* [ ] `💀\LastDragon_ru\LaraASP\GraphQL\SearchBy\Operators\Traits\ScoutSupport` => [`WithScoutSupport`][code-links/f7fa8cd7df69c5a4]

* [ ] `@searchByOperatorCondition` => `@searchByOperatorChild` (and class too)

* [ ] `@searchByOperatorProperty` => `@searchByOperatorCondition` (and class too)

* [ ] `@sortByOperatorProperty` => `@sortByOperatorChild` (and class too)

* [ ] `@sortByOperatorField` => `@sortByOperatorSort` (and class too)

* [ ] `💀\LastDragon_ru\LaraASP\GraphQL\Stream\Contracts\StreamFactory::enhance()` removed

* [ ] [`Directive`][code-links/bed52c4a6cb03cac]

[//]: # (start: code-links)
[//]: # (warning: Generated automatically. Do not edit.)

[code-links/372c362d9f824e7f]: src/Builder/Contracts/BuilderFieldResolver.php
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Contracts\BuilderFieldResolver"

[code-links/4da92573cf155b67]: src/Builder/Contracts/Context.php
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Contracts\Context"

[code-links/69acaf2657f34907]: src/Builder/Contracts/Handler.php
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Contracts\Handler"

[code-links/93c5d66b7f26a3ec]: src/Builder/Contracts/Operator.php
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Contracts\Operator"

[code-links/3972e727bec7c972]: src/Builder/Contracts/Scope.php
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Contracts\Scope"

[code-links/3c9ddc100b69df14]: src/Builder/Contracts/TypeDefinition.php
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Contracts\TypeDefinition"

[code-links/ac7acd6cc65a080d]: src/Builder/Contracts/TypeDefinition.php#L18-L28
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Contracts\TypeDefinition::getTypeDefinition()"

[code-links/95d8c0cb57870603]: src/Builder/Contracts/TypeProvider.php
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Contracts\TypeProvider"

[code-links/8462c350ae3f58ec]: src/Builder/Contracts/TypeSource.php
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Contracts\TypeSource"

[code-links/e547fd7224724e03]: src/Builder/Directives/HandlerDirective.php
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Directives\HandlerDirective"

[code-links/89331c0547a570ec]: src/Builder/Exceptions/Client/ConditionTooManyFields.php
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Exceptions\Client\ConditionTooManyFields"

[code-links/2cd9d43238896ed8]: src/Builder/Field.php
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Field"

[code-links/3027be4084984b5a]: src/Builder/Manipulator.php
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Manipulator"

[code-links/786d31a251fa3c1e]: src/Builder/Operators.php
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Operators"

[code-links/e0d23d0df71d20ae]: src/Builder/Traits/HandlerOperator.php
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Traits\HandlerOperator"

[code-links/f7fa8cd7df69c5a4]: src/Builder/Traits/WithScoutSupport.php
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Traits\WithScoutSupport"

[code-links/6c3b5e426f3af114]: src/Builder/Types/InputObject.php
    "\LastDragon_ru\LaraASP\GraphQL\Builder\Types\InputObject"

[code-links/5a85dae192df8d40]: src/PackageProvider.php
    "\LastDragon_ru\LaraASP\GraphQL\PackageProvider"

[code-links/9ad31c571587f0f4]: src/Scalars/JsonStringType.php
    "\LastDragon_ru\LaraASP\GraphQL\Scalars\JsonStringType"

[code-links/ab92ab72ccf08721]: src/SearchBy/Definitions/SearchByOperatorFieldDirective.php
    "\LastDragon_ru\LaraASP\GraphQL\SearchBy\Definitions\SearchByOperatorFieldDirective"

[code-links/5f93528c6eb9dc8f]: src/SearchBy/Operators.php#L59
    "\LastDragon_ru\LaraASP\GraphQL\SearchBy\Operators::Object"

[code-links/b26bb0f7b2034eb1]: src/SortBy/Definitions/SortByOperatorFieldDirective.php
    "\LastDragon_ru\LaraASP\GraphQL\SortBy\Definitions\SortByOperatorFieldDirective"

[code-links/107e39e7d99461b2]: src/SortBy/Operators/Operator.php
    "\LastDragon_ru\LaraASP\GraphQL\SortBy\Operators\Operator"

[code-links/bed52c4a6cb03cac]: src/Stream/Directives/Directive.php
    "\LastDragon_ru\LaraASP\GraphQL\Stream\Directives\Directive"

[code-links/2b084802cce4981b]: ../lara-asp-graphql-testing/src/Assertions.php#L81-L90
    "\LastDragon_ru\LaraASP\GraphQL\Testing\Assertions::assertGraphQLSchemaEquals()"

[code-links/947cddaaef5e3f1b]: src/Utils/AstManipulator.php#L309-L350
    "\LastDragon_ru\LaraASP\GraphQL\Utils\AstManipulator::getOriginType()"

[//]: # (end: code-links)
