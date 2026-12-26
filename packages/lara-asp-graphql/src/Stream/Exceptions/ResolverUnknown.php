<?php declare(strict_types = 1);

namespace LastDragon_ru\LaraASP\GraphQL\Stream\Exceptions;

use LastDragon_ru\LaraASP\GraphQL\Stream\Directives\Directive;
use Stringable;
use Throwable;

use function sprintf;

class ResolverUnknown extends StreamException {
    public function __construct(
        protected Stringable|string $source,
        ?Throwable $previous = null,
    ) {
        parent::__construct(
            sprintf(
                'The `%s` is unknown for `%s`.',
                Directive::ArgResolver,
                $this->source,
            ),
            $previous,
        );
    }

    public function getSource(): Stringable|string {
        return $this->source;
    }
}
