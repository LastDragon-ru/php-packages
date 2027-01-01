<?php declare(strict_types = 1);

namespace LastDragon_ru\GraphQL\Printer\Settings;

use LastDragon_ru\GraphQL\Printer\Contracts\DirectiveFilter;
use LastDragon_ru\GraphQL\Printer\Contracts\TypeFilter;
use LastDragon_ru\GraphQL\Printer\Filters\GraphQLDirectiveFilter;
use Override;

/**
 * These settings close as possible to {@see \GraphQL\Utils\SchemaPrinter}.
 */
class GraphQLSettings extends ImmutableSettings {
    #[Override]
    protected string           $space                             = ' ';
    #[Override]
    protected string           $indent                            = '  ';
    #[Override]
    protected string           $fileEnd                           = "\n";
    #[Override]
    protected string           $lineEnd                           = "\n";
    #[Override]
    protected int              $lineLength                        = 80;
    #[Override]
    protected bool             $printDirectives                   = true;
    #[Override]
    protected bool             $printDirectiveDefinitions         = false;
    #[Override]
    protected bool             $printUnusedDefinitions            = true;
    #[Override]
    protected bool             $normalizeDefinitions              = true;
    #[Override]
    protected bool             $normalizeUnions                   = false;
    #[Override]
    protected bool             $normalizeEnums                    = false;
    #[Override]
    protected bool             $normalizeInterfaces               = false;
    #[Override]
    protected bool             $normalizeFields                   = false;
    #[Override]
    protected bool             $normalizeArguments                = false;
    #[Override]
    protected bool             $normalizeDescription              = false;
    #[Override]
    protected bool             $normalizeDirectives               = false;
    #[Override]
    protected bool             $normalizeDirectiveLocations       = false;
    #[Override]
    protected bool             $alwaysMultilineUnions             = false;
    #[Override]
    protected bool             $alwaysMultilineArguments          = false;
    #[Override]
    protected bool             $alwaysMultilineInterfaces         = false;
    #[Override]
    protected bool             $alwaysMultilineDirectives         = false;
    #[Override]
    protected bool             $alwaysMultilineDirectiveLocations = false;
    #[Override]
    protected ?TypeFilter      $typeFilter                        = null;
    #[Override]
    protected ?TypeFilter      $typeDefinitionFilter              = null;
    #[Override]
    protected ?DirectiveFilter $directiveFilter                   = null;
    #[Override]
    protected ?DirectiveFilter $directiveDefinitionFilter         = null;

    public function __construct() {
        parent::__construct();

        $this->directiveFilter = new GraphQLDirectiveFilter();
    }
}
