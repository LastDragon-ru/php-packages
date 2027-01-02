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

[include:file]: ../../docs/Shared/Upgrade/FromV11.md
[//]: # (start: preprocess/5705a40b0be0fa1c)
[//]: # (warning: Generated automatically. Do not edit.)

* [ ] PHP 8.4 is not supported anymore. Migrate to the newer version.

[//]: # (end: preprocess/5705a40b0be0fa1c)

## Upgrade from v10

[include:file]: ../../docs/Shared/Upgrade/FromV10.md
[//]: # (start: preprocess/3f19382f79c2085d)
[//]: # (warning: Generated automatically. Do not edit.)

* [ ] PHP 8.3 is not supported anymore. Migrate to the newer version.

[//]: # (end: preprocess/3f19382f79c2085d)

* [ ] PHPUnit v11 and v12 are not supported anymore. Migrate to the newer versions.

* [ ] Extension `💀\LastDragon_ru\PhpUnit\Extensions\StrictScalarCompare\Extension` removed, the [`Extension`][code-links/4ec6b74a682f8155] should be used instead.

## Upgrade from v9

* [ ] Extension `💀\LastDragon_ru\PhpUnit\Extensions\StrictScalarCompare\Extension` renamed to [`Extension`][code-links/4ec6b74a682f8155] 🤝

[//]: # (start: code-links)
[//]: # (warning: Generated automatically. Do not edit.)

[code-links/4ec6b74a682f8155]: src/Extensions/StrictScalarComparator/Extension.php
    "\LastDragon_ru\PhpUnit\Extensions\StrictScalarComparator\Extension"

[//]: # (end: code-links)
