<?php declare(strict_types=1);

namespace MLL\RectorConfig\Rector;

use Illuminate\Support\Collection;
use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Name\FullyQualified;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

/**
 * @see \MLL\RectorConfig\Tests\Rector\NewCollectionRector\NewCollectionRectorTest
 */
final class NewCollectionRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Replace collect() and Collection::make() with new Collection()', [
            new CodeSample(
                <<<'CODE_SAMPLE'
collect([1, 2]);
\Illuminate\Support\Collection::make([1, 2]);
CODE_SAMPLE,
                <<<'CODE_SAMPLE'
new \Illuminate\Support\Collection([1, 2]);
new \Illuminate\Support\Collection([1, 2]);
CODE_SAMPLE,
            ),
        ]);
    }

    /** @return array<class-string<Node>> */
    public function getNodeTypes(): array
    {
        return [FuncCall::class, StaticCall::class];
    }

    /** @param FuncCall|StaticCall $node */
    public function refactor(Node $node): ?Node
    {
        if ($node->isFirstClassCallable()) {
            return null;
        }

        if (! $this->constructsCollection($node)) {
            return null;
        }

        return new New_(new FullyQualified(Collection::class), $node->args);
    }

    private function constructsCollection(FuncCall|StaticCall $node): bool
    {
        if ($node instanceof FuncCall) {
            return $this->isName($node, 'collect');
        }

        return $this->isName($node->class, Collection::class)
            && $this->isName($node->name, 'make');
    }
}
