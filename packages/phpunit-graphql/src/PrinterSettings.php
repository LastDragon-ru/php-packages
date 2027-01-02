<?php declare(strict_types = 1);

namespace LastDragon_ru\PhpUnit\GraphQL;

use Closure;
use LastDragon_ru\GraphQL\Printer\Contracts\DirectiveFilter;
use LastDragon_ru\GraphQL\Printer\Contracts\TypeFilter;
use LastDragon_ru\GraphQL\Printer\Settings\ImmutableSettings;
use Override;

class PrinterSettings extends ImmutableSettings {
    #[Override]
    protected string           $space                             = ' ';
    #[Override]
    protected string           $indent                            = '    ';
    #[Override]
    protected string           $fileEnd                           = "\n";
    #[Override]
    protected string           $lineEnd                           = "\n";
    #[Override]
    protected int              $lineLength                        = 80;
    #[Override]
    protected bool             $printDirectives                   = true;
    #[Override]
    protected bool             $printDirectiveDefinitions         = true;
    #[Override]
    protected bool             $printUnusedDefinitions            = false;
    #[Override]
    protected bool             $normalizeDefinitions              = true;
    #[Override]
    protected bool             $normalizeUnions                   = true;
    #[Override]
    protected bool             $normalizeEnums                    = true;
    #[Override]
    protected bool             $normalizeInterfaces               = true;
    #[Override]
    protected bool             $normalizeFields                   = true;
    #[Override]
    protected bool             $normalizeArguments                = false;
    #[Override]
    protected bool             $normalizeDescription              = true;
    #[Override]
    protected bool             $normalizeDirectives               = false;
    #[Override]
    protected bool             $normalizeDirectiveLocations       = true;
    #[Override]
    protected bool             $alwaysMultilineUnions             = true;
    #[Override]
    protected bool             $alwaysMultilineArguments          = true;
    #[Override]
    protected bool             $alwaysMultilineInterfaces         = true;
    #[Override]
    protected bool             $alwaysMultilineDirectiveLocations = true;
    #[Override]
    protected ?TypeFilter      $typeFilter                        = null;
    #[Override]
    protected ?TypeFilter      $typeDefinitionFilter              = null;
    #[Override]
    protected ?DirectiveFilter $directiveFilter                   = null;
    #[Override]
    protected ?DirectiveFilter $directiveDefinitionFilter         = null;

    /**
     * @param TypeFilter|Closure(string,bool):bool|null $value
     */
    #[Override]
    public function setTypeFilter(TypeFilter|Closure|null $value): static {
        if ($value instanceof Closure) {
            $value = $this->makeTypeFilter($value);
        }

        return parent::setTypeFilter($value);
    }

    /**
     * @param TypeFilter|Closure(string,bool):bool|null $value
     */
    #[Override]
    public function setTypeDefinitionFilter(TypeFilter|Closure|null $value): static {
        if ($value instanceof Closure) {
            $value = $this->makeTypeFilter($value);
        }

        return parent::setTypeDefinitionFilter($value);
    }

    /**
     * @param DirectiveFilter|Closure(string,bool):bool|null $value
     */
    #[Override]
    public function setDirectiveFilter(DirectiveFilter|Closure|null $value): static {
        if ($value instanceof Closure) {
            $value = $this->makeDirectiveFilter($value);
        }

        return parent::setDirectiveFilter($value);
    }

    /**
     * @param DirectiveFilter|Closure(string,bool):bool|null $value
     */
    #[Override]
    public function setDirectiveDefinitionFilter(DirectiveFilter|Closure|null $value): static {
        if ($value instanceof Closure) {
            $value = $this->makeDirectiveFilter($value);
        }

        return parent::setDirectiveDefinitionFilter($value);
    }

    /**
     * @param Closure(string,bool):bool $closure
     */
    protected function makeTypeFilter(Closure $closure): TypeFilter {
        return new class($closure) implements TypeFilter {
            /**
             * @param Closure(string,bool):bool $filter
             */
            public function __construct(
                protected Closure $filter,
            ) {
                // empty
            }

            #[Override]
            public function isAllowedType(string $type, bool $isStandard): bool {
                return ($this->filter)($type, $isStandard);
            }
        };
    }

    /**
     * @param Closure(string, bool):bool $closure
     */
    protected function makeDirectiveFilter(Closure $closure): DirectiveFilter {
        return new class($closure) implements DirectiveFilter {
            /**
             * @param Closure(string, bool):bool $filter
             */
            public function __construct(
                protected Closure $filter,
            ) {
                // empty
            }

            #[Override]
            public function isAllowedDirective(string $directive, bool $isStandard): bool {
                return ($this->filter)($directive, $isStandard);
            }
        };
    }
}
