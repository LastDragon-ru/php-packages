<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\Testing\Package;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Foundation\Bootstrap\HandleExceptions;
use Override;

use function get_error_handler;
use function set_error_handler;

/**
 * Laravel overrides an error handler, and PHPUnit cannot see errors anymore.
 * It is fine for fatal/warnings, but not for deprecations. The class catches
 * them and passes to PHPUnit.
 *
 * @internal
 */
class ExceptionHandler extends HandleExceptions {
    #[Override]
    public function bootstrap(Application $app): void {
        $previous = get_error_handler();

        parent::bootstrap($app);

        $current = get_error_handler();

        if ($previous !== null && $current !== null && $previous !== $current) {
            set_error_handler(
                function (int $level, string $message, string $file, int $line) use ($previous, $current): bool {
                    return $this->isDeprecation($level)
                        ? (bool) ($previous($level, $message, $file, $line) ?? true)
                        : (bool) ($current($level, $message, $file, $line) ?? true);
                },
            );
        }
    }
}
