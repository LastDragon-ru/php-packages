# Text Parser

There are several tools to generate full-featured parsers even for PHP[^1]. They are overkill when you just need to parse something simple. In such cases, you might decide to create your own parser. There are a lot of articles/examples on the web, and actually it is not too difficult than you might think. This is yet another package to simplify writing fast and memory-efficient parsers that can parse unbounded strings.

[^1]: <https://en.wikipedia.org/wiki/Comparison_of_parser_generators>

[include:artisan]: <lara-asp-documentator:requirements "{$directory}">
[//]: # (start: preprocess/78cfc4c7c7c55577)
[//]: # (warning: Generated automatically. Do not edit.)

# Requirements

| Requirement  | Constraint          | Supported by |
|--------------|---------------------|------------------|
|  PHP  | `^8.6` |  `HEAD`   |
|  | `^8.5` |   `HEAD ⋯ 11.0.0`   |
|  | `^8.4` |   `11.2.1 ⋯ 9.2.0`   |
|  | `^8.3` |   `10.3.0 ⋯ 9.2.0`   |

[//]: # (end: preprocess/78cfc4c7c7c55577)

[include:template]: ../../docs/Shared/Installation.md ({"data": {"package": "text-parser"}})
[//]: # (start: preprocess/61edde0e805c71f6)
[//]: # (warning: Generated automatically. Do not edit.)

# Installation

```shell
composer require lastdragon-ru/text-parser
```

[//]: # (end: preprocess/61edde0e805c71f6)

# Introduction

As an example, I will show how to create a parser for mathematical expressions like `2 - (1 + 2) / 3` and how to calculate them as a bonus.

[include:example]: ./docs/Examples/Calculator.php
[//]: # (start: preprocess/a4933bd628ef331b)
[//]: # (warning: Generated automatically. Do not edit.)

```php
<?php declare(strict_types = 1);

namespace LastDragon_ru\TextParser\Docs\Examples;

use LastDragon_ru\LaraASP\Dev\App\Example;
use LastDragon_ru\TextParser\Docs\Calculator\Calculator;

Example::dump(
    (new Calculator())->calculate('2 - (1 + 2) / 3'),
);
```

The `(new Calculator())->calculate('2 - (1 + 2) / 3')` is:

```plain
1
```

[//]: # (end: preprocess/a4933bd628ef331b)

Our mathematical expression will be a string, subject to the following rules:

* numbers (positive integers only)
* operators (addition `+`, subtraction `-`, multiplication `*`, and division `/`)
* sub-expressions inside `(` and `)`
* space(s) ` ` that can be used as delimiters to increase readability
* Numbers and sub-expressions should be separated by an operator

We will start from the end, from the complete implementation of the parser, and then I will describe what is going on inside it:

[include:example]: ./docs/Calculator/Parser.php
[//]: # (start: preprocess/c5d50a0ee08674d8)
[//]: # (warning: Generated automatically. Do not edit.)

```php
<?php declare(strict_types = 1);

namespace LastDragon_ru\TextParser\Docs\Calculator;

use LastDragon_ru\TextParser\Docs\Calculator\Ast\Factories\ExpressionNodeFactory;
use LastDragon_ru\TextParser\Docs\Calculator\Ast\Node;
use LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\ExpressionNode;
use LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\ExpressionNodeChild;
use LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\NumberNode;
use LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\OperatorAdditionNode;
use LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\OperatorDivisionNode;
use LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\OperatorMultiplicationNode;
use LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\OperatorNode;
use LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\OperatorSubtractionNode;
use LastDragon_ru\TextParser\Iterables\TransactionalIterable;
use LastDragon_ru\TextParser\Tokenizer\Token;
use LastDragon_ru\TextParser\Tokenizer\Tokenizer;
use LogicException;

use function filter_var;
use function preg_match;

use const FILTER_NULL_ON_FAILURE;
use const FILTER_VALIDATE_INT;

class Parser {
    public function __construct() {
        // empty
    }

    public function parse(string $pattern): ?ExpressionNode {
        $node = null;

        try {
            $iterable = (new Tokenizer(Lexeme::class))->tokenize([$pattern]);
            $node     = $this->parseExpression($iterable);
        } catch (LogicException) {
            // The `$pattern` is not a valid expression
        }

        return $node;
    }

    /**
     * @param iterable<mixed, Token<Lexeme>> $iterable
     */
    protected function parseExpression(iterable $iterable): ?ExpressionNode {
        $iterable = new TransactionalIterable($iterable, 64, 1);
        $factory  = new ExpressionNodeFactory();

        while ($iterable->valid()) {
            $factory->push($this->parseExpressionChild($iterable));
        }

        return $factory->create();
    }

    /**
     * @param TransactionalIterable<Token<Lexeme>> $iterable
     */
    protected function parseExpressionChild(TransactionalIterable $iterable): (Node&ExpressionNodeChild)|null {
        return $this->parseSubExpression($iterable)
            ?? $this->parseOperator($iterable)
            ?? $this->parseNumber($iterable)
            ?? $this->parseSpace($iterable);
    }

    /**
     * @param TransactionalIterable<Token<Lexeme>> $iterable
     */
    protected function parseSubExpression(TransactionalIterable $iterable): ?ExpressionNode {
        // Is `(`?
        if ($iterable[0]?->name !== Lexeme::LeftParenthesis) {
            return null;
        }

        // Begin
        $iterable->begin();
        $iterable->next();

        // Parse
        $node    = null;
        $factory = new ExpressionNodeFactory();

        while ($iterable->valid()) {
            // Is `)`?
            if ($iterable[0]?->name === Lexeme::RightParenthesis) {
                $node = $factory->create();

                $iterable->next();

                break;
            }

            // Child
            $factory->push(
                $this->parseExpressionChild($iterable),
            );
        }

        // Commit
        $iterable->end($node);

        // Return
        return $node;
    }

    /**
     * @param TransactionalIterable<Token<Lexeme>> $iterable
     */
    protected function parseOperator(TransactionalIterable $iterable): ?OperatorNode {
        $node = match ($iterable[0]->name ?? null) {
            Lexeme::Plus     => new OperatorAdditionNode(),
            Lexeme::Minus    => new OperatorSubtractionNode(),
            Lexeme::Asterisk => new OperatorMultiplicationNode(),
            Lexeme::Slash    => new OperatorDivisionNode(),
            default          => null,
        };

        if ($node !== null) {
            $iterable->next();
        }

        return $node;
    }

    /**
     * @param TransactionalIterable<Token<Lexeme>> $iterable
     */
    protected function parseNumber(TransactionalIterable $iterable): ?NumberNode {
        // String?
        if ($iterable[0] === null || $iterable[0]->name !== null) {
            return null;
        }

        // Number?
        $number = $iterable[0]->value;
        $number = preg_match('/^[0-9]+$/u', $number) === 1
            ? filter_var($number, FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE)
            : null;
        $node   = $number !== null ? new NumberNode($number) : null;

        if ($node !== null) {
            $iterable->next();
        }

        // Return
        return $node;
    }

    /**
     * @param TransactionalIterable<Token<Lexeme>> $iterable
     */
    protected function parseSpace(TransactionalIterable $iterable): (Node&ExpressionNodeChild)|null {
        // Only spaces allowed here
        if ($iterable[0]?->name !== Lexeme::Space) {
            throw new LogicException('The string is not a mathematical expression.');
        } else {
            $iterable->next();
        }

        return null;
    }
}
```

[//]: # (end: preprocess/c5d50a0ee08674d8)

And the resulting AST:

[include:example]: ./docs/Examples/Parser.php
[//]: # (start: preprocess/ec94ccf0933d552f)
[//]: # (warning: Generated automatically. Do not edit.)

```php
<?php declare(strict_types = 1);

namespace LastDragon_ru\TextParser\Docs\Examples;

use LastDragon_ru\LaraASP\Dev\App\Example;
use LastDragon_ru\TextParser\Docs\Calculator\Parser;

Example::dump(
    (new Parser())->parse('2 - (1 + 2) / 3'),
);
```

The `(new Parser())->parse('2 - (1 + 2) / 3')` is:

```plain
LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\ExpressionNode {
  +children: [
    LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\NumberNode {
      +value: 2
    },
    LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\OperatorSubtractionNode {},
    LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\ExpressionNode {
      +children: [
        LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\NumberNode {
          +value: 1
        },
        LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\OperatorAdditionNode {},
        LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\NumberNode {
          +value: 2
        },
      ]
    },
    LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\OperatorDivisionNode {},
    LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\NumberNode {
      +value: 3
    },
  ]
}
```

[//]: # (end: preprocess/ec94ccf0933d552f)

# Tokenizer

First, we should split the input string into tokens, which happens inside the [`Parser::parse()`][code-links/b84ae5a44e02f512]. The [`Tokenizer`][code-links/680ddd300ebebd55] accepts a backed enum(s) and uses their values as delimiters (a value can be a single character or a string). According to our rules, we need the following tokens:

[include:example]: docs/Calculator/Lexeme.php
[//]: # (start: preprocess/25f4ad3089ae74a5)
[//]: # (warning: Generated automatically. Do not edit.)

```php
<?php declare(strict_types = 1);

namespace LastDragon_ru\TextParser\Docs\Calculator;

enum Lexeme: string {
    case Plus             = '+';
    case Minus            = '-';
    case Asterisk         = '*';
    case Slash            = '/';
    case Space            = ' ';
    case LeftParenthesis  = '(';
    case RightParenthesis = ')';
}
```

[//]: # (end: preprocess/25f4ad3089ae74a5)

After tokenization, we will have the list of tokens for further processing. Note that [`Token::$name`][code-links/0d92bddcd098f4b5] contains the enum case or `null` for strings.

[include:example]: ./docs/Examples/Tokenizer.php
[//]: # (start: preprocess/726e983b5650acd2)
[//]: # (warning: Generated automatically. Do not edit.)

```php
<?php declare(strict_types = 1);

namespace LastDragon_ru\TextParser\Docs\Examples;

use LastDragon_ru\LaraASP\Dev\App\Example;
use LastDragon_ru\TextParser\Docs\Calculator\Lexeme;
use LastDragon_ru\TextParser\Tokenizer\Tokenizer;

use function iterator_to_array;

$input     = '2 - (1 + 2) / 3';
$tokenizer = new Tokenizer(Lexeme::class);
$tokens    = $tokenizer->tokenize([$input]);

Example::dump(iterator_to_array($tokens));
```

<details><summary>Example output</summary>

The `iterator_to_array($tokens)` is:

```plain
[
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: null
    +value: "2"
    +offset: 0
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: LastDragon_ru\TextParser\Docs\Calculator\Lexeme {#1
      +name: "Space"
      +value: " "
    }
    +value: " "
    +offset: 1
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: LastDragon_ru\TextParser\Docs\Calculator\Lexeme {
      +name: "Minus"
      +value: "-"
    }
    +value: "-"
    +offset: 2
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: LastDragon_ru\TextParser\Docs\Calculator\Lexeme {#1}
    +value: " "
    +offset: 3
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: LastDragon_ru\TextParser\Docs\Calculator\Lexeme {
      +name: "LeftParenthesis"
      +value: "("
    }
    +value: "("
    +offset: 4
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: null
    +value: "1"
    +offset: 5
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: LastDragon_ru\TextParser\Docs\Calculator\Lexeme {#1}
    +value: " "
    +offset: 6
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: LastDragon_ru\TextParser\Docs\Calculator\Lexeme {
      +name: "Plus"
      +value: "+"
    }
    +value: "+"
    +offset: 7
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: LastDragon_ru\TextParser\Docs\Calculator\Lexeme {#1}
    +value: " "
    +offset: 8
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: null
    +value: "2"
    +offset: 9
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: LastDragon_ru\TextParser\Docs\Calculator\Lexeme {
      +name: "RightParenthesis"
      +value: ")"
    }
    +value: ")"
    +offset: 10
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: LastDragon_ru\TextParser\Docs\Calculator\Lexeme {#1}
    +value: " "
    +offset: 11
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: LastDragon_ru\TextParser\Docs\Calculator\Lexeme {
      +name: "Slash"
      +value: "/"
    }
    +value: "/"
    +offset: 12
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: LastDragon_ru\TextParser\Docs\Calculator\Lexeme {#1}
    +value: " "
    +offset: 13
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: null
    +value: "3"
    +offset: 14
  },
]
```

</details>

[//]: # (end: preprocess/726e983b5650acd2)

# Parser

Next, we pass tokens into [`Parser::parseExpression()`][code-links/9110a629f7b2dbe5] where we create an instance of [`TransactionalIterable`][code-links/080b62df2cf20def] and start converting tokens into AST. The [`TransactionalIterable`][code-links/080b62df2cf20def] is very important - it not only returns the current/next/previous token and allows navigating back and forward, but also supports transactions to process nested structures (e.g. sub-expressions) and roll back if parsing failed (e.g. if `)` is missed).

[include:example]: ./docs/Examples/TransactionalIterable.php
[//]: # (start: preprocess/b06c2cb28b3533e3)
[//]: # (warning: Generated automatically. Do not edit.)

```php
<?php declare(strict_types = 1);

namespace LastDragon_ru\TextParser\Docs\Examples;

use LastDragon_ru\LaraASP\Dev\App\Example;
use LastDragon_ru\TextParser\Docs\Calculator\Lexeme;
use LastDragon_ru\TextParser\Iterables\TransactionalIterable;
use LastDragon_ru\TextParser\Tokenizer\Tokenizer;

$input    = '1 + 2';
$tokens   = (new Tokenizer(Lexeme::class))->tokenize([$input]);
$iterable = new TransactionalIterable($tokens, 5, 5);

Example::dump($iterable[0]);
Example::dump($iterable[4]);

$iterable->next(2);
$iterable->begin();     // start nested

Example::dump($iterable[-2]);
Example::dump($iterable[0]);
Example::dump($iterable[2]);

$iterable->rollback();  // oops

Example::dump($iterable[0]);
```

<details><summary>Example output</summary>

The `$iterable[0]` is:

```plain
LastDragon_ru\TextParser\Tokenizer\Token {
  +name: null
  +value: "1"
  +offset: 0
}
```

The `$iterable[4]` is:

```plain
LastDragon_ru\TextParser\Tokenizer\Token {
  +name: null
  +value: "2"
  +offset: 4
}
```

The `$iterable[-2]` is:

```plain
LastDragon_ru\TextParser\Tokenizer\Token {
  +name: null
  +value: "1"
  +offset: 0
}
```

The `$iterable[0]` is:

```plain
LastDragon_ru\TextParser\Tokenizer\Token {
  +name: LastDragon_ru\TextParser\Docs\Calculator\Lexeme {
    +name: "Plus"
    +value: "+"
  }
  +value: "+"
  +offset: 2
}
```

The `$iterable[2]` is:

```plain
LastDragon_ru\TextParser\Tokenizer\Token {
  +name: null
  +value: "2"
  +offset: 4
}
```

The `$iterable[0]` is:

```plain
LastDragon_ru\TextParser\Tokenizer\Token {
  +name: LastDragon_ru\TextParser\Docs\Calculator\Lexeme {
    +name: "Plus"
    +value: "+"
  }
  +value: "+"
  +offset: 2
}
```

</details>

[//]: # (end: preprocess/b06c2cb28b3533e3)

All other methods just create AST nodes and check that the expression is correct. You may notice the [`ExpressionNodeFactory`][code-links/67f9a6d07d654cf5] class, which is a subclass of [`NodeFactory`][code-links/9f54b060f507219d]. In our case, the [`ExpressionNodeFactory`][code-links/67f9a6d07d654cf5] helps to simplify the code, and it also checks that an operator between numbers/expressions (one of our requirements).

In the general case, the main reason for '\LastDragon_ru\TextParser\Ast\NodeFactory' is merging a sequence of child nodes (of the same class) into one node. The [`Tokenizer`][code-links/680ddd300ebebd55] may generate a lot of "string" tokens (especially if escaping is supported), but we usually want only one (`abc`) node in AST instead of multiple (`a`, `b`, and `c`) nodes. If you use static analysis tools like PHPStan, the class will guarantee the type safety too.

[include:example]: ./docs/Examples/NodeFactory.php
[//]: # (start: preprocess/afca766e69136c71)
[//]: # (warning: Generated automatically. Do not edit.)

```php
<?php declare(strict_types = 1);

namespace LastDragon_ru\TextParser\Docs\Examples;

use LastDragon_ru\LaraASP\Dev\App\Example;
use LastDragon_ru\TextParser\Ast\NodeFactory;
use LastDragon_ru\TextParser\Ast\NodeString;
use Override;

// phpcs:disable PSR1.Files.SideEffects
// phpcs:disable PSR1.Classes.ClassDeclaration.MultipleClasses

interface Node {
    // empty
}

readonly class ChildNode extends NodeString implements Node {
    // empty
}

class ParentNode implements Node {
    public function __construct(
        /**
         * @var list<Node>
         */
        public array $children,
    ) {
        // empty
    }
}

/**
 * @extends NodeFactory<ParentNode, ChildNode>
 */
class Factory extends NodeFactory {
    #[Override]
    protected function make(): ?object {
        return $this->children !== [] ? new ParentNode($this->children) : null;
    }
}

$factory = new Factory();

$factory->push(new ChildNode('a'));
$factory->push(new ChildNode('b'));
$factory->push(new ChildNode('c'));

Example::dump($factory->create()); // create and reset
Example::dump($factory->create()); // `null`
```

The `$factory->create()` is:

```plain
LastDragon_ru\TextParser\Docs\Examples\ParentNode {
  +children: [
    LastDragon_ru\TextParser\Docs\Examples\ChildNode {
      +string: "abc"
    },
  ]
}
```

The `$factory->create()` is:

```plain
null
```

[//]: # (end: preprocess/afca766e69136c71)

# AST

As you can see, our AST for mathematical expressions doesn't have references to parent/next/previous nodes. It makes the parser simple and reduces memory usage. The [`Cursor`][code-links/9281635e2ef16472] class can be used to navigate the AST in all directions.

[include:example]: ./docs/Examples/Cursor.php
[//]: # (start: preprocess/613e86b97662c891)
[//]: # (warning: Generated automatically. Do not edit.)

```php
<?php declare(strict_types = 1);

namespace LastDragon_ru\TextParser\Docs\Examples;

use LastDragon_ru\LaraASP\Dev\App\Example;
use LastDragon_ru\TextParser\Docs\Calculator\Ast\Cursor;
use LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\ExpressionNode;
use LastDragon_ru\TextParser\Docs\Calculator\Parser;

use function assert;

// Parse
$ast = (new Parser())->parse('2 - (1 + 2) / 3');

assert($ast instanceof ExpressionNode);

// Create the cursor
$cursor = new Cursor($ast);

// Children can be iterated via $children axis
foreach ($cursor->children as $child) {
    Example::dump($child->node);
    break;
}

// Also possible to get n-th child
Example::dump($cursor->children->get(2));

// And next/previous
Example::dump($cursor->children->get(2)->next->node ?? null);
Example::dump($cursor->children->get(2)->previous->node ?? null);
```

<details><summary>Example output</summary>

```plain
LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\NumberNode {
  +value: 2
}
```

The `$cursor->children->get(2)` is:

```plain
LastDragon_ru\TextParser\Docs\Calculator\Ast\Cursor {
  +node: LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\ExpressionNode {#1
    +children: [
      LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\NumberNode {
        +value: 1
      },
      LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\OperatorAdditionNode {},
      LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\NumberNode {
        +value: 2
      },
    ]
  }
  +parent: LastDragon_ru\TextParser\Docs\Calculator\Ast\Cursor {
    +node: LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\ExpressionNode {
      +children: [
        LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\NumberNode {
          +value: 2
        },
        LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\OperatorSubtractionNode {},
        LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\ExpressionNode {#1},
        LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\OperatorDivisionNode {},
        LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\NumberNode {
          +value: 3
        },
      ]
    }
    +parent: null
    +offset: null
    +next: Symfony\Component\VarDumper\Caster\VirtualStub {#2
      +type: 1
      +class: "~ ?LastDragon_ru\TextParser\Cursor\Cursor"
      +value: "Virtual property"
      +cut: 0
      +handle: 0
      +refCount: 0
      +position: 0
      +attr: [
        "virtual" => true,
      ]
    }
    +previous: Symfony\Component\VarDumper\Caster\VirtualStub {#3
      +type: 1
      +class: "~ ?LastDragon_ru\TextParser\Cursor\Cursor"
      +value: "Virtual property"
      +cut: 0
      +handle: 0
      +refCount: 0
      +position: 0
      +attr: [
        "virtual" => true,
      ]
    }
    +children: Symfony\Component\VarDumper\Caster\VirtualStub {#4
      +type: 1
      +class: "~ LastDragon_ru\TextParser\Cursor\Axis&LastDragon_ru\TextParser\Cursor\Offsettable"
      +value: "Virtual property"
      +cut: 0
      +handle: 0
      +refCount: 0
      +position: 0
      +attr: [
        "virtual" => true,
      ]
    }
  }
  +offset: 2
  +next: Symfony\Component\VarDumper\Caster\VirtualStub {#2}
  +previous: Symfony\Component\VarDumper\Caster\VirtualStub {#3}
  +children: Symfony\Component\VarDumper\Caster\VirtualStub {#4}
}
```

The `$cursor->children->get(2)->next->node ?? null` is:

```plain
LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\OperatorDivisionNode {}
```

The `$cursor->children->get(2)->previous->node ?? null` is:

```plain
LastDragon_ru\TextParser\Docs\Calculator\Ast\Nodes\OperatorSubtractionNode {}
```

</details>

[//]: # (end: preprocess/613e86b97662c891)

# Escape

You can wrap tokens into [`TokenUnescapeIterable`][code-links/c8a490f0d02d6c18]:

[include:example]: ./docs/Examples/Escape.php
[//]: # (start: preprocess/49c559faa304d8f3)
[//]: # (warning: Generated automatically. Do not edit.)

```php
<?php declare(strict_types = 1);

namespace LastDragon_ru\TextParser\Docs\Examples;

use LastDragon_ru\LaraASP\Dev\App\Example;
use LastDragon_ru\TextParser\Iterables\TokenUnescapeIterable;
use LastDragon_ru\TextParser\Tokenizer\Tokenizer;

use function iterator_to_array;

// phpcs:disable PSR1.Files.SideEffects
// phpcs:disable PSR1.Classes.ClassDeclaration.MultipleClasses

enum Lexeme: string {
    case Slash     = '/';
    case Backslash = '\\';
}

$input     = 'a/b\\/\\c';
$tokenizer = new Tokenizer(Lexeme::class);
$tokens    = $tokenizer->tokenize([$input]);
$tokens    = new TokenUnescapeIterable($tokens, Lexeme::Backslash);

Example::dump(iterator_to_array($tokens));
```

The `iterator_to_array($tokens)` is:

```plain
[
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: null
    +value: "a"
    +offset: 0
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: LastDragon_ru\TextParser\Docs\Examples\Lexeme {
      +name: "Slash"
      +value: "/"
    }
    +value: "/"
    +offset: 1
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: null
    +value: "b"
    +offset: 2
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: null
    +value: "/"
    +offset: 4
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: LastDragon_ru\TextParser\Docs\Examples\Lexeme {
      +name: "Backslash"
      +value: "\"
    }
    +value: "\"
    +offset: 5
  },
  LastDragon_ru\TextParser\Tokenizer\Token {
    +name: null
    +value: "c"
    +offset: 6
  },
]
```

[//]: # (end: preprocess/49c559faa304d8f3)

# Limitations

Internally, the package uses `preg_match()` with the `u` modifier to split string(s) into tokens because this is probably the fastest way in PHP (if you have a better way, please create an issue/PR/etc). The con is that the internal encoding is always `UTF-8`. Thus, if you need to parse strings in another encoding, you must convert them into `UTF-8` before parsing.

Multiple tokens that are the same string/character are not supported yet. Moreover, if they conflict, no error will be reported. The priority is undefined.

The input string potentially may have infinite length. But, [`Token::$offset`][code-links/f66047d5bcf6fb77] has `int` type so its max value is `PHP_INT_MAX`. Also, it may be limited by the size of the [`TransactionalIterable`][code-links/080b62df2cf20def] buffers (relevant for nested nodes).

There are no line numbers, only [`Token::$offset`][code-links/f66047d5bcf6fb77] from the beginning of the string. If you need them, you need to add token(s) for EOL and process/calculate within the parser.

There is also no special code to check unclosed parentheses or to throw an error if the string cannot be parsed. It should also be done within the parser implementation.

# Bonus

To calculate mathematical expressions, we are using the [shunting yard algorithm](https://en.wikipedia.org/wiki/Shunting_yard_algorithm) to convert our AST into [Reverse Polish Notation](https://en.wikipedia.org/wiki/Reverse_Polish_notation). The implementation is even simpler than usual, because `(...)` is represented as sub-nodes and no special actions are needed; please see the [`Calculator`][code-links/d908d60f571f6934] class.

# Upgrading

Please follow [Upgrade Guide](UPGRADE.md).

[include:file]: ../../docs/Shared/Contributing.md
[//]: # (start: preprocess/c4ba75080f5a48b7)
[//]: # (warning: Generated automatically. Do not edit.)

# Contributing

Please use the [main repository](https://github.com/LastDragon-ru/php-packages) to [report issues](https://github.com/LastDragon-ru/php-packages/issues), send [pull requests](https://github.com/LastDragon-ru/php-packages/pulls), or [ask questions](https://github.com/LastDragon-ru/php-packages/discussions).

[//]: # (end: preprocess/c4ba75080f5a48b7)

[//]: # (start: code-links)
[//]: # (warning: Generated automatically. Do not edit.)

[code-links/9f54b060f507219d]: src/Ast/NodeFactory.php
    "\LastDragon_ru\TextParser\Ast\NodeFactory"

[code-links/9281635e2ef16472]: src/Cursor/Cursor.php
    "\LastDragon_ru\TextParser\Cursor\Cursor"

[code-links/67f9a6d07d654cf5]: docs/Calculator/Ast/Factories/ExpressionNodeFactory.php
    "\LastDragon_ru\TextParser\Docs\Calculator\Ast\Factories\ExpressionNodeFactory"

[code-links/d908d60f571f6934]: docs/Calculator/Calculator.php
    "\LastDragon_ru\TextParser\Docs\Calculator\Calculator"

[code-links/b84ae5a44e02f512]: docs/Calculator/Parser.php#L31-L42
    "\LastDragon_ru\TextParser\Docs\Calculator\Parser::parse()"

[code-links/9110a629f7b2dbe5]: docs/Calculator/Parser.php#L44-L56
    "\LastDragon_ru\TextParser\Docs\Calculator\Parser::parseExpression()"

[code-links/c8a490f0d02d6c18]: src/Iterables/TokenUnescapeIterable.php
    "\LastDragon_ru\TextParser\Iterables\TokenUnescapeIterable"

[code-links/080b62df2cf20def]: src/Iterables/TransactionalIterable.php
    "\LastDragon_ru\TextParser\Iterables\TransactionalIterable"

[code-links/0d92bddcd098f4b5]: src/Tokenizer/Token.php#L12-L15
    "\LastDragon_ru\TextParser\Tokenizer\Token::$name"

[code-links/f66047d5bcf6fb77]: src/Tokenizer/Token.php#L17
    "\LastDragon_ru\TextParser\Tokenizer\Token::$offset"

[code-links/680ddd300ebebd55]: src/Tokenizer/Tokenizer.php
    "\LastDragon_ru\TextParser\Tokenizer\Tokenizer"

[//]: # (end: code-links)
