<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\Testing\Package;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Foundation\Bootstrap\HandleExceptions as IlluminateHandleExceptions;
use LastDragon_ru\LaraASP\Testing\Assertions\Assertions;
use LastDragon_ru\LaraASP\Testing\Concerns\Concerns;
use LastDragon_ru\LaraASP\Testing\Utils\WithTranslations;
use LastDragon_ru\PhpUnit\Assertions as PhpUnitAssertions;
use LogicException;
use Orchestra\Testbench\Bootstrap\HandleExceptions as TestbenchHandleExceptions;
use Orchestra\Testbench\TestCase as TestbenchTestCase;
use Override;

use function array_merge;

/**
 * Special test case for packages with application.
 *
 * @required orchestra/testbench package
 *
 * @internal
 */
abstract class TestCase extends TestbenchTestCase {
    use Assertions;
    use Concerns;
    use PhpUnitAssertions {
        PhpUnitAssertions::assertDirectoryEquals insteadof Assertions;
    }
    use WithConfig;
    use WithFaker;
    use WithTranslations;

    #[Override]
    protected function app(): Application {
        return $this->app ?? throw new LogicException('Application not yet initialized.');
    }

    #[Override]
    protected function overrideApplicationBindings($app): array {
        return array_merge(parent::overrideApplicationBindings($app), [
            IlluminateHandleExceptions::class => ExceptionHandler::class,
            TestbenchHandleExceptions::class  => ExceptionHandler::class, // @phpstan-ignore classConstant.internalClass
        ]);
    }
}
