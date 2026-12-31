# Structure

The project is a monorepo. Packages are located inside the `./packages` directory. The main language is PHP 8.4[^3].

# Work Rules

* Trust PHPStan as the source of truth; do not use your own judgment to second-guess it.
* Do not change `vendor`, `vendor-bin`, `node_modules`, and other package-manager, internal, or hidden directories.
* If there are changes, after the task is done
  * Regenerate docs if needed (Markdown changes, examples outdated, etc.).
  * Validate commit changes (`validate:commit`).
  * Fix all errors.
  * Commit.
* If there are breaking changes, then provide steps to migrate and update package `UPGRADE.md`.

# Development

## Default Command Execution Environment

* You are running on the host, but the project requires the Docker container to run.
* If the container is not running
  * Start it first with `docker compose up -d` (it will automatically install all required dependencies). Wait until the `app` service is running (you can check with `docker compose ps`).
  * Stop it when the work is done or canceled, but only if you started it; leave an already running container as is.
* Do not update Docker configs and project dependencies unless requested.
* Running commands
  * By default, commands should be run inside the container.
    * Filesystem operations, file searching/editing, etc. - host (preferred) or container.
    * Package managers - container only.
    * `git` - host only.
  * Prefix every container command with `docker compose exec -T app` (`-T` disables pseudo-TTY allocation, needed in non-interactive shells).
  * Use Composer scripts if available (see examples below).
  * Examples:
    * Composer script: `docker compose exec -T app composer run <script>`
    * Shell script: `docker compose exec -T app bash -c "..."`
    * Tests: `docker compose exec -T app composer run phpunit`

# Composer Rules

* Dependency constraints should be the same across all packages, including the root.
* If the root `composer.json` is updated, update all other packages, and vice versa.

## Scripts

> [!IMPORTANT]
>
> * Do not run the corresponding tools/binaries directly. They must run only as a composer script.
> * The document may refer to these scripts without `composer run`; for example, `phpstan` means `composer run phpstan`.

* `markdownlint` - Lints Markdown.
  * no args - whole project.
  * `-- -- --no-globs <glob>` - file(s).
* `monorepo-builder` - Validates that the same dependency constraints are used across the root and all packages.
* `phpcbf` - Fixes coding standards.
  * no args - whole project.
  * `-- <file|directory>` - file(s)/directory(s).
* `phpcs` - Checks coding standards.
  * no args - whole project.
  * `-- <file|directory>` - file(s)/directory(s).
* `phpstan` - Statically analyzes PHP code. Always run it for the whole project.
  * `-- --fix` - automatically fix errors where possible.
* `phpunit` - Runs the PHPUnit tests.
* `rebuild:docs` - Regenerates docs and auto-fixes Markdown lint issues.
  * Do not run the command inside a git worktree (the root repo is not available inside the container, so `git` fails with "not a git repository"). Warn the user to run it by hand in a valid environment.
  * If it fails, it is most likely an error in the Markdown document. Check and fix it.
* `validate:commit` - Validates all changes for the commit.

# PHP Rules

* `phpcs` is the source of truth for the code style.
* The project follows PSR-12 with some additions[^4].
* Do not fetch the coding standard definition; just follow the rules instead.
* If in doubt about a style detail, run the tools instead of guessing.
* If the rules below conflict with `phpcs`, warn the user to review them.
* Line length is not enforced by `phpcs`, but keep lines readable. The soft max line length is 120 characters.

## File Structure

* Every file starts with the declare statement, then the namespace, then the imports, then the class definition.

```php
<?php declare(strict_types = 1);   // spaces around =, line 1

namespace ...;

use ClassA;                        // classes, alphabetical
use ClassB;

use function func_a;               // functions, alphabetical (every global fn must be imported)
use function func_b;

use const CONST_A;                 // consts, alphabetical
```

## Namespaces and Imports

* One namespace per file.
* FQCNs are not allowed; use imports instead. This also applies to global functions and constants: every used global function must be imported with `use function`, every used global constant with `use const`.
* Imports are written one per line in alphabetical order. Group use statements (like `use Foo\{Bar, Baz}`) and a leading backslash are not allowed.
* `self` should be used instead of the current class name.

## Classes and Members

* Opening braces for classes and methods are on the same line; the closing brace is on its own line.
* `final` is forbidden unless redefined by other rules.
* Prefer `readonly` properties to getters/setters. It is also recommended for value objects.
* Class constants must have explicit visibility, a type, and a PascalCase name (for example, `public const string Name = '...';`).
* Define one constant or property per statement.
* Do not prefix class names with `Abstract`, `Interface`, or `Trait`.
* Write method signatures across multiple lines when they are long or when a parameter has an attribute; add a trailing comma in a multi-line parameter list.
* An empty method body must contain a comment (for example, `// empty`).
* Use constructor property promotion where appropriate.

## Type Hints and Docblocks

* Always declare parameter and return types.
* Nullable types use the `?Type` shorthand; in unions, `null` goes last (for example, `int|float|null`); DNF types are written without spaces (for example, `(A&B)|C`).
* Docblock array types use the full generic form (`array<string, mixed>`), never the short `Type[]` form.
* Do not use `/* @var ... */`. Types should be inferable without it.
* Docblocks should follow Markdown rules, but coding rules take precedence.
* Code names should use `{@see Class}`, `Class::method()`, etc. instead of inline code. If `phpcs` complains about an unused import that is used only for a code name, then add `@see Class` to the docblock.
* The soft max docblock line length is 80 characters (excludes typehints).

## Expressions and Control Structures

* Always use `===` and `!==` instead of `==` and `!=`.
* Prefer the null coalescing operators (`??` and `??=`), the null-safe operator (`?->`), and the short ternary (`?:`).
* Do not assign in conditions; wrap boolean sub-expressions in explicit parentheses.
* A closure that does not use `$this` must be declared `static`.
* Use nowdoc instead of heredoc when no interpolation is needed.
* Write numeric literals with five or more digits before the decimal point with `_` separators (for example, `100_000`).
* Always use parentheses in `new` expressions (for example, `new Foo()`).
* Use `Foo::class` instead of a class-name string.

## Arrays, Calls and Formatting

* Add trailing commas in multi-line arrays, function calls, and declarations.
* Align `=>` arrows in multi-line arrays and consecutive `=` assignments (match the surrounding code; `phpcbf` fixes the rest).
* Long calls must be split across multiple lines.

## Attributes

* Write one attribute per line; joining attributes (like `#[Foo, Bar]`) is not allowed.
* Attributes of a class or method are ordered alphabetically, placed after the docblock, and must not be separated from the declaration by a blank line.
* Use `#[Override]` if possible on every member that overrides a parent member.

## Tests

* Add PHPUnit tests for each new public feature except obvious code, one-line code, or regular class properties.
* The test file lives next to the tested class and uses the same namespace.
* The class must extend the base `<PackageNamespace>\Package\TestCase` class (e.g. [`TestCase`][code-links/07c61295f4985174] for `lara-asp-core`).
* Declare the test class `final`, mark it `@internal`, and cover the tested class with the `#[CoversClass(...)]` attribute.
* Test methods are named `test<Case>()` and return `void`.
* Prefer data providers (`#[DataProvider]`) when multiple similar cases need to be tested.
* Prefer PHPUnit mocks over Mockery (always use `PHPUnit\Framework\Attributes\DisableReturnValueGenerationForTestDoubles` attribute).
* Class body structure (wrapper not needed unless more than one section):

  ```plain
    // <editor-fold desc="Tests">
    // =========================================================================
    <tests>
    // </editor-fold>

    // <editor-fold desc="DataProviders">
    // =========================================================================
    <data providers>
    // </editor-fold>

    // <editor-fold desc="Helpers">
    // =========================================================================
    <helpers>
    // </editor-fold>
  ```

# Markdown Rules

* File system paths
  * must be relative to the current Markdown file or root project.
  * must use `/` as directory separator.
* Code names must use FQCN form and output as inline code
  * `Namespace\Class`
  * `Namespace\Class::Const`
  * `Namespace\Class::$property`
  * `Namespace\Class::method()`
  * `Namespace\Class::method($argument)`
* Composer package name must use full name (with vendor) and output as inline code. Version/Constraint (if present) should be added into the name.
* GraphQL directive names must start with `@` and output as inline code.
* Markdown may contain auto-generated sections
  * An auto-generated section starts with a link reference definition (except the `code-links` section) and is followed by an optional body until the end of the marker.
  * Possible labels for auto-generated sections[^2]
    * "include:document-list"
    * "include:example"
    * "include:artisan"
    * "include:file"
    * "include:template"
    * "include:docblock"
    * "include:graphql-directive"
  * Do not change autogenerated sections.
* Markdown may contain auto-generated `code-links`
  * The `code-links` section is marked with the `code-links` marker.
  * Every link reference definition in this section is used in a `code-link`.
  * Do not change the `code-links` section directly. Just replace a `code-link` with the code name instead (it will be converted back to the link when the documentation is rebuilt).

# Commit Rules

* Make commits unsigned (`git commit --no-gpg-sign`) unless you have your own signing key.

## Commit Message Rules

* Should follow Markdown rules, but commit rules take precedence.
* Must follow Conventional Commits rules.

Structure

```plain
<type>[(<scope>)][<breaking-change mark>]: <description>

[<body>]

[footer(s)]
```

Examples

* feat(lara-asp-graphql/`@stream`)!: Added `@stream` directive.
* chore(lara-asp-dev, lara-asp-serializer): Required `symfony/property-access:^8.1.0`.
* dev(tools): Updated `phpstan/phpstan:2.3.5`.

The `type` is one of the standard types[^1]

* `feat` - A new feature.
* `perf` - A code change that improves performance.
* `fix` - A bug fix.
* `deprecate` - A code change that deprecates or removes the previously deprecated part of the public API.
* `chore` - Something important but not related to any other category.
* `revert` - A code change that reverts a previous change.
* `docs` - Documentation only changes.
* `refactor` - Restructuring existing code without new features or fixes.
* `test` - Adding missing/new tests or correcting existing ones.
* `ci` - Changes to CI configuration files and scripts.

or one of the additional types (used only to make history cleaner):

* `dev` - Changes to dev tools (e.g. `vendor-bin` updates).

The `scope` is

* The package name if the source of the change is mainly related to one package; it should match the directory name.
* The `tools` if `./vendor-bin` changes.
* The `github` if GitHub workflow changes (e.g. `github/release` for `.github/workflows/release.yml`).
* May be multiple, should be separated by commas with a space.

The Breaking-change Mark (`!`) should be added if the commit changes the public API (protected members are also considered public) of any package (except code marked `@internal`) in a way that breaks external code. The mark is independent of the `type` and `scope`: it can be combined with any `type`, and must be evaluated on its own even when the `type` or `scope` is already specified.

The commit `description`

* It should not be overly verbose or contain unnecessary details.
* It should start with a capital character.

If the change relates to the GraphQL directive from the `lara-asp-graphql` package, the `scope` must also contain the directive name.

[^1]: The types defined in `.release-it/config.js`.

[^2]: The sections defined in `.markdownlint-cli2.yaml`, see `MD053` rule.

[^3]: Min PHP version from root `composer.json`.

[^4]: Coding standard defined in `phpcs.xml`.

[//]: # (start: code-links)
[//]: # (warning: Generated automatically. Do not edit.)

[code-links/07c61295f4985174]: packages/lara-asp-core/src/Package/TestCase.php
    "\LastDragon_ru\LaraASP\Core\Package\TestCase"

[//]: # (end: code-links)
