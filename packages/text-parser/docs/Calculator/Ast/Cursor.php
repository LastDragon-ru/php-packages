<?php declare(strict_types = 1);

namespace LastDragon_ru\TextParser\Docs\Calculator\Ast;

use LastDragon_ru\TextParser\Cursor\Axes\ArrayAxis;
use LastDragon_ru\TextParser\Cursor\Axis;
use LastDragon_ru\TextParser\Cursor\Cursor as NodeCursor;
use LastDragon_ru\TextParser\Cursor\Offsettable;
use Override;

/**
 * @template TNode of Node
 *
 * @extends NodeCursor<Node, TNode>
 */
class Cursor extends NodeCursor {
    /**
     * @var Axis<static<Node>>&Offsettable<static<Node>>
     */
    #[Override]
    public Axis&Offsettable $children {
        get => new ArrayAxis(
            fn ($node, $offset) => new static($node, $this, $offset),
            $this->node instanceof NodeParent ? $this->node->children : [],
        );
    }
}
