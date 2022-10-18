<?php

namespace App\Support\Linting\Linters;

use PhpParser\Node;
use PhpParser\Node\Scalar\String_;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\FindingVisitor;
use PhpParser\Parser;
use Tighten\TLint\BaseLinter;
use Tighten\TLint\Linters\Concerns\LintsNonConfigFiles;

class NoArtisanConfigClearCall extends BaseLinter
{
    use LintsNonConfigFiles;

    public const DESCRIPTION = "Don't use Artisan::call('config:clear')";

    public function lint(Parser $parser)
    {
        $traverser = new NodeTraverser;

        $visitor = new FindingVisitor(function (Node $node) {
            return $node instanceof Node\Expr\StaticCall
                && $node->name instanceof Node\Identifier
                && $node->class instanceof Node\Name
                && $node->class->toString() === 'Artisan'
                && $node->name->toString() === 'call'
                && collect($node->args)->map(function (Node\Arg $arg) {
                    return ($arg->value instanceof String_) ? $arg->value->value : null;
                })->filter()->contains('config:clear');
        });

        $traverser->addVisitor($visitor);

        $traverser->traverse($parser->parse($this->code));

        return $visitor->getFoundNodes();
    }
}
