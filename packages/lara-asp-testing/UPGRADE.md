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

* [ ] PHPUnit v11 and v12 are not supported anymore. Migrate to the newer versions.

* [ ] Previously deprecated assertions/constraints were removed.

* [ ] Deprecated extension `💀\LastDragon_ru\LaraASP\Testing\Requirements\PhpUnit\Extension` removed, please use [`\LastDragon_ru\PhpUnit\Extensions\Requirements\Extension`][code-links/7e51b51dd292df33] instead.

* [ ] Deprecated class `💀\LastDragon_ru\LaraASP\Testing\Utils\WithTempFile` removed, the [`TempFile`][code-links/2ed0bfaade389715] should be used instead.

* [ ] Deprecated class `💀\LastDragon_ru\LaraASP\Testing\Utils\WithTempDirectory` removed, the [`TempDirectory`][code-links/988d0b3180c21a3f] should be used instead.

# Upgrade from v9

* [ ] Class `💀\LastDragon_ru\LaraASP\Testing\Utils\WithTempFile` deprecated, the [`TempFile`][code-links/2ed0bfaade389715] should be used instead 🤝

* [ ] Class `💀\LastDragon_ru\LaraASP\Testing\Utils\WithTempDirectory` deprecated, the [`TempDirectory`][code-links/988d0b3180c21a3f] should be used instead 🤝

* [ ] Trait `💀\LastDragon_ru\LaraASP\Testing\Assertions\FileSystemAssertions` deprecated, the [`Assertions`][code-links/d3222cbf284d2c91] should be used instead 🤝

* [ ] XML Assertions are deprecated, the [`lastdragon-ru/phpunit-xml`](../phpunit-xml/README.md) should be used instead 🤝

* [ ] Extension `💀\LastDragon_ru\LaraASP\Testing\Requirements\PhpUnit\Extension` deprecated, please use [`\LastDragon_ru\PhpUnit\Extensions\Requirements\Extension`][code-links/7e51b51dd292df33] instead 🤝

* [ ] Trait `💀\LastDragon_ru\LaraASP\Testing\Concerns\StrictAssertEquals` deprecated, please use [`\LastDragon_ru\PhpUnit\Extensions\StrictScalarComparator\Extension`][code-links/4ec6b74a682f8155] instead 🤝

* [ ] Trait [`💀WithTestData`][code-links/c1153ff984856b36] and [`💀\LastDragon_ru\LaraASP\Testing\Utils\TestData`][code-links/84706d7f00aadc5e] deprecated, please use [`\LastDragon_ru\PhpUnit\Utils\TestData`][code-links/ded4ad00d1ea1842] instead 🤝

# Upgrade from v7

[include:file]: ../../docs/Shared/Upgrade/FromV7.md
[//]: # (start: preprocess/c45228918cc92f69)
[//]: # (warning: Generated automatically. Do not edit.)

* [ ] PHP 8.2 is not supported anymore. Migrate to the newer version.
* [ ] Laravel v10 is not supported anymore. Migrate to the newer version.

[//]: # (end: preprocess/c45228918cc92f69)

# Upgrade from v6

[include:file]: ../../docs/Shared/Upgrade/FromV6.md
[//]: # (start: preprocess/9679e76379216855)
[//]: # (warning: Generated automatically. Do not edit.)

* [ ] PHP 8.1 is not supported anymore. Migrate to the newer version.

* [ ] Direct usages of `Container::getInstances()` were replaced by explicit constructor parameters. You may need to update your code accordingly (#151).

[//]: # (end: preprocess/9679e76379216855)

* [ ] The following traits required the `app()` method to get access to the Container (#151):
  * [`ScheduleAssertions`][code-links/5bf3a6e818e8ec48]
  * [`Override`][code-links/a5e57679c3a947a6]
  * [`WithQueryLog`][code-links/e6637d2e31bd9516]
  * `💀\LastDragon_ru\LaraASP\Testing\Database\RefreshDatabaseIfEmpty`
  * [`WithTranslations`][code-links/733eb8fbc4b211a5]

  ```php
  protected function app(): Application {
      return $this->app;
  }
  ```

* [ ] [`ScheduleAssertions`][code-links/5bf3a6e818e8ec48] methods became non-static and signature changes (#151).

# Upgrade from v5

[include:file]: ../../docs/Shared/Upgrade/FromV5.md
[//]: # (start: preprocess/2e85dad2b0618274)
[//]: # (warning: Generated automatically. Do not edit.)

* [ ] Laravel v9 is not supported anymore. Migrate to the newer version.

[//]: # (end: preprocess/2e85dad2b0618274)

* [ ] Replace `CronableAssertions::assertCronableRegistered()` with `ScheduleAssertions::assertScheduled()`.

[//]: # (start: code-links)
[//]: # (warning: Generated automatically. Do not edit.)

[code-links/5bf3a6e818e8ec48]: src/Assertions/Application/ScheduleAssertions.php
    "\LastDragon_ru\LaraASP\Testing\Assertions\Application\ScheduleAssertions"

[code-links/a5e57679c3a947a6]: src/Concerns/Override.php
    "\LastDragon_ru\LaraASP\Testing\Concerns\Override"

[code-links/e6637d2e31bd9516]: src/Database/QueryLog/WithQueryLog.php
    "\LastDragon_ru\LaraASP\Testing\Database\QueryLog\WithQueryLog"

[code-links/84706d7f00aadc5e]: src/Utils/TestData.php
    "\LastDragon_ru\LaraASP\Testing\Utils\TestData"

[code-links/c1153ff984856b36]: src/Utils/WithTestData.php
    "\LastDragon_ru\LaraASP\Testing\Utils\WithTestData"

[code-links/733eb8fbc4b211a5]: src/Utils/WithTranslations.php
    "\LastDragon_ru\LaraASP\Testing\Utils\WithTranslations"

[code-links/7e51b51dd292df33]: ../phpunit-extensions/src/Extensions/Requirements/Extension.php
    "\LastDragon_ru\PhpUnit\Extensions\Requirements\Extension"

[code-links/4ec6b74a682f8155]: ../phpunit-extensions/src/Extensions/StrictScalarComparator/Extension.php
    "\LastDragon_ru\PhpUnit\Extensions\StrictScalarComparator\Extension"

[code-links/d3222cbf284d2c91]: ../phpunit-extensions/src/Filesystem/Assertions.php
    "\LastDragon_ru\PhpUnit\Filesystem\Assertions"

[code-links/988d0b3180c21a3f]: ../phpunit-extensions/src/Utils/TempDirectory.php
    "\LastDragon_ru\PhpUnit\Utils\TempDirectory"

[code-links/2ed0bfaade389715]: ../phpunit-extensions/src/Utils/TempFile.php
    "\LastDragon_ru\PhpUnit\Utils\TempFile"

[code-links/ded4ad00d1ea1842]: ../phpunit-extensions/src/Utils/TestData.php
    "\LastDragon_ru\PhpUnit\Utils\TestData"

[//]: # (end: code-links)
