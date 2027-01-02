# PHPUnit Extensions 🐝

Various useful assertions/extensions for PHPUnit.

[include:artisan]: <lara-asp-documentator:requirements "{$directory}">
[//]: # (start: preprocess/78cfc4c7c7c55577)
[//]: # (warning: Generated automatically. Do not edit.)

# Requirements

| Requirement  | Constraint          | Supported by |
|--------------|---------------------|------------------|
|  PHP  | `^8.6` |  `HEAD`   |
|  | `^8.5` |   `HEAD ⋯ 11.0.0`   |
|  | `^8.4` |   `11.2.1 ⋯ 10.0.0`   |
|  | `^8.3` |   `10.3.0 ⋯ 10.0.0`   |
|  PHPUnit  | `^13.0.0` |   `HEAD ⋯ 11.0.0`   |
|  | `^12.0.0` |   `10.3.0 ⋯ 10.0.0`   |
|  | `^11.3.0` |   `10.3.0 ⋯ 10.1.0`   |
|  | `^11.2.0` |  `10.0.0`   |

[//]: # (end: preprocess/78cfc4c7c7c55577)

[include:template]: ../../docs/Shared/InstallationDev.md ({"data": {"package": "phpunit-extensions"}})
[//]: # (start: preprocess/d6ee4eda354f4977)
[//]: # (warning: Generated automatically. Do not edit.)

# Installation

> [!NOTE]
>
> The package is intended to be used in development only.

```shell
composer require --dev lastdragon-ru/phpunit-extensions
```

[//]: # (end: preprocess/d6ee4eda354f4977)

# Extensions

> [!NOTE]
> You can include all available extensions via
>
> ```xml
> <?xml version="1.0" encoding="UTF-8"?>
> <phpunit>
>     <!-- ... -->
>     <extensions>
>         <bootstrap class="\LastDragon_ru\PhpUnit\Extensions\Extension"/>
>     </extensions>
>     <!-- ... -->
> </phpunit>
> ```

## Strict Scalar Compare

By default, PHPUnit compares scalars via `==` operator, so `Assert::assertEquals(1, true)` will pass. The extension adds its own [`Comparator`][code-links/90a38a9b706aebb5] to compare scalars via `===` operator.

To [register extension](https://docs.phpunit.de/en/12.5/extending-phpunit.html#registering-an-extension-from-a-composer-package) update your `phpunit.xml`:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit>
    <!-- ... -->
    <extensions>
        <bootstrap class="\LastDragon_ru\PhpUnit\Extensions\StrictScalarComparator\Extension"/>
    </extensions>
    <!-- ... -->
</phpunit>
```

## Test Requirements

PHPUnit provides several attributes like `\PHPUnit\Framework\Attributes\RequiresPhp` that allow skipping the test if the condition is not met. But there is no way to check if a specific composer package is installed or not. The extension fills this gap.

To [register extension](https://docs.phpunit.de/en/12.5/extending-phpunit.html#registering-an-extension-from-a-composer-package) update your `phpunit.xml`:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit>
    <!-- ... -->
    <extensions>
        <bootstrap class="\LastDragon_ru\PhpUnit\Extensions\Requirements\Extension"/>
    </extensions>
    <!-- ... -->
</phpunit>
```

[include:example]: ./docs/Examples/RequirementsExtensionTest.php
[//]: # (start: preprocess/a201179110b693b9)
[//]: # (warning: Generated automatically. Do not edit.)

```php
<?php declare(strict_types = 1);

namespace LastDragon_ru\PhpUnit\Docs\Examples;

use Composer\InstalledVersions;
use LastDragon_ru\PhpUnit\Extensions\Requirements\Attributes\RequiresPackage;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[RequiresPackage('phpunit/phpunit')]
final class RequirementsExtensionTest extends TestCase {
    #[RequiresPackage('phpunit/phpunit', '>=10.0.0')]
    public function testSomething(): void {
        self::assertTrue(InstalledVersions::isInstalled('phpunit/phpunit'));
    }
}
```

[//]: # (end: preprocess/a201179110b693b9)

## Path Comparator

The [`DirectoryPath`][code-links/eff996e6f7f5e6b3]/[`FilePath`][code-links/43d8e2c832b53052] have internal properties which make direct comparison impossible. The extension provides a special comparator that compares paths via [`Path::equals()`][code-links/4159fe98c06c052e].

To [register extension](https://docs.phpunit.de/en/12.5/extending-phpunit.html#registering-an-extension-from-a-composer-package) update your `phpunit.xml`:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit>
    <!-- ... -->
    <extensions>
        <bootstrap class="\LastDragon_ru\PhpUnit\Extensions\PathComparator\Extension"/>
    </extensions>
    <!-- ... -->
</phpunit>
```

# Assertions

> [!NOTE]
> You can include all available assertions via `use` [`\LastDragon_ru\PhpUnit\Assertions`][code-links/8ddbbc27bf46e25a] or only needed via individual traits like [`\LastDragon_ru\PhpUnit\Filesystem\Assertions`][code-links/d3222cbf284d2c91].

* [`\LastDragon_ru\PhpUnit\Filesystem\Assertions::assertDirectoryEquals()`][code-links/c6a20e117a6f2c45] - Asserts that Directory equals Directory.
* [`\LastDragon_ru\PhpUnit\Filesystem\Assertions::assertDirectoryEmpty()`][code-links/faed13c93f9ed240] - Asserts that Directory is empty.

# Constraints

## [`DirectoryEquals`][code-links/e645f74c9dd01bc1]

[include:docblock]: src/Filesystem/Constraints/DirectoryEquals.php
[//]: # (start: preprocess/280bafbe4f4b8167)
[//]: # (warning: Generated automatically. Do not edit.)

Compares two directories. By default, directories are equal if the list of
their children is the same, and files have the same content. Permissions are
ignored. You can override `\self::properties()` and `\self::equal()`
to customize comparison logic.

[//]: # (end: preprocess/280bafbe4f4b8167)

# Utilities

## [`TestData`][code-links/ded4ad00d1ea1842]

[include:docblock]: src/Utils/TestData.php
[//]: # (start: preprocess/882c71f1b5a04671)
[//]: # (warning: Generated automatically. Do not edit.)

Small helper to load data associated with the test.

[//]: # (end: preprocess/882c71f1b5a04671)

## [`TempFile`][code-links/2ed0bfaade389715]

[include:docblock]: src/Utils/TempFile.php
[//]: # (start: preprocess/4daefce210284202)
[//]: # (warning: Generated automatically. Do not edit.)

Creates a temporary file in the system temp directory. The file will be
removed after the instance removal.

[//]: # (end: preprocess/4daefce210284202)

## [`TempDirectory`][code-links/988d0b3180c21a3f]

[include:docblock]: src/Utils/TempDirectory.php
[//]: # (start: preprocess/337f8e1f2ed8e4ba)
[//]: # (warning: Generated automatically. Do not edit.)

Creates a temporary directory in the system temp directory. The directory will
be removed after the instance removal.

[//]: # (end: preprocess/337f8e1f2ed8e4ba)

# Upgrading

Please follow [Upgrade Guide](UPGRADE.md).

[include:file]: ../../docs/Shared/Contributing.md
[//]: # (start: preprocess/c4ba75080f5a48b7)
[//]: # (warning: Generated automatically. Do not edit.)

# Contributing

Please use the [main repository](https://github.com/LastDragon-ru/php-packages) to [report issues](https://github.com/LastDragon-ru/php-packages/issues), send [pull requests](https://github.com/LastDragon-ru/php-packages/pulls), or [ask questions](https://github.com/LastDragon-ru/php-packages/discussions).

[//]: # (end: preprocess/c4ba75080f5a48b7)

[//]: # (start: code-links)
[//]: # (warning: Generated automatically. Do not edit.)

[code-links/eff996e6f7f5e6b3]: ../path/src/DirectoryPath.php
    "\LastDragon_ru\Path\DirectoryPath"

[code-links/43d8e2c832b53052]: ../path/src/FilePath.php
    "\LastDragon_ru\Path\FilePath"

[code-links/4159fe98c06c052e]: ../path/src/Path.php#L225-L228
    "\LastDragon_ru\Path\Path::equals()"

[code-links/8ddbbc27bf46e25a]: src/Assertions.php
    "\LastDragon_ru\PhpUnit\Assertions"

[code-links/90a38a9b706aebb5]: src/Extensions/StrictScalarComparator/Comparator.php
    "\LastDragon_ru\PhpUnit\Extensions\StrictScalarComparator\Comparator"

[code-links/d3222cbf284d2c91]: src/Filesystem/Assertions.php
    "\LastDragon_ru\PhpUnit\Filesystem\Assertions"

[code-links/faed13c93f9ed240]: src/Filesystem/Assertions.php#L34-L47
    "\LastDragon_ru\PhpUnit\Filesystem\Assertions::assertDirectoryEmpty()"

[code-links/c6a20e117a6f2c45]: src/Filesystem/Assertions.php#L16-L32
    "\LastDragon_ru\PhpUnit\Filesystem\Assertions::assertDirectoryEquals()"

[code-links/e645f74c9dd01bc1]: src/Filesystem/Constraints/DirectoryEquals.php
    "\LastDragon_ru\PhpUnit\Filesystem\Constraints\DirectoryEquals"

[code-links/988d0b3180c21a3f]: src/Utils/TempDirectory.php
    "\LastDragon_ru\PhpUnit\Utils\TempDirectory"

[code-links/2ed0bfaade389715]: src/Utils/TempFile.php
    "\LastDragon_ru\PhpUnit\Utils\TempFile"

[code-links/ded4ad00d1ea1842]: src/Utils/TestData.php
    "\LastDragon_ru\PhpUnit\Utils\TestData"

[//]: # (end: code-links)
