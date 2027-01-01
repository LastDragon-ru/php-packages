<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\Documentator\Processor\Tasks\Preprocess\Instructions\IncludeArtisan;

use LastDragon_ru\LaraASP\Documentator\Processor\Tasks\Preprocess\Contracts\Parameters as InstructionParameters;
use Override;

readonly class Parameters implements InstructionParameters {
    public function __construct(
        /**
         * Artisan command. The following special variables are supported:
         *
         * * `{$directory}` - path of the directory where the file is located.
         * * `{$file}` - path of the file.
         *
         * @var non-empty-string
         */
        #[Override]
        public string $target,
    ) {
        // empty
    }
}
