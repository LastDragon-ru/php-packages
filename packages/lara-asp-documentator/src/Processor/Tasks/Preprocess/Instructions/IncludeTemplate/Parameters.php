<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\Documentator\Processor\Tasks\Preprocess\Instructions\IncludeTemplate;

use LastDragon_ru\LaraASP\Documentator\Processor\Tasks\Preprocess\Contracts\Parameters as InstructionParameters;
use Override;

readonly class Parameters implements InstructionParameters {
    public function __construct(
        /**
         * File path.
         *
         * @var non-empty-string
         */
        #[Override]
        public string $target,
        /**
         * Array of variables (`${name}`) to replace.
         *
         * @var array<string, scalar|null>
         */
        public array $data,
    ) {
        // empty
    }
}
