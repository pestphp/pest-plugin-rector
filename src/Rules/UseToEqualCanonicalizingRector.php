<?php

declare(strict_types=1);

namespace Pest\Rector\Rules;

use Pest\Rector\AbstractRector;
use Pest\Rector\ValueObject\CodeSample\CodeSample;
use Pest\Rector\ValueObject\RuleDefinition;
use PhpParser\Node;

final class UseToEqualCanonicalizingRector extends AbstractRector
{
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Retired rule: sort() mutates its input and returns a boolean',
            [new CodeSample('expect(sort($a))->toBe(sort($b));', 'expect(sort($a))->toBe(sort($b));')],
        );
    }

    /**
     * @return list<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [];
    }

    public function refactor(Node $node): ?Node
    {
        return null;
    }
}
