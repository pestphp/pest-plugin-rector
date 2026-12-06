<?php

declare(strict_types=1);

namespace Pest\Rector\Rules;

use Pest\Rector\AbstractRector;
use Pest\Rector\Concerns\ExpectChainValidation;
use Pest\Rector\ValueObject\CodeSample\CodeSample;
use Pest\Rector\ValueObject\RuleDefinition;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;

final class UseToBeIpAddressRector extends AbstractRector
{
    use ExpectChainValidation;

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Converts unflagged FILTER_VALIDATE_IP checks to toBeIpAddress() matcher',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
expect(filter_var($value, FILTER_VALIDATE_IP))->not->toBeFalse();
expect(filter_var($value, FILTER_VALIDATE_IP))->toBeFalse();
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
expect($value)->toBeIpAddress();
expect($value)->not->toBeIpAddress();
CODE_SAMPLE
                ),
            ]
        );
    }

    /**
     * @return array<class-string<Node>>
     */
    public function getNodeTypes(): array
    {
        return [MethodCall::class];
    }

    /**
     * @param  MethodCall  $node
     */
    public function refactor(Node $node): ?Node
    {
        $extracted = $this->extractFunctionFromExpect($node, ['filter_var'], ['toBeFalse']);
        if ($extracted === null || $node->args !== []) {
            return null;
        }

        $expectArg = $extracted['expectCall']->args[0] ?? null;
        if (! $expectArg instanceof Arg || $expectArg->name instanceof Identifier || $expectArg->unpack) {
            return null;
        }

        $funcCall = $extracted['funcCall'];
        if (count($funcCall->args) !== 2) {
            return null;
        }

        [$valueArg, $filterArg] = $funcCall->args;
        if (! $valueArg instanceof Arg || $valueArg->name instanceof Identifier || $valueArg->unpack) {
            return null;
        }

        if (! $filterArg instanceof Arg || $filterArg->name instanceof Identifier || $filterArg->unpack) {
            return null;
        }

        if (! $filterArg->value instanceof ConstFetch || ! $this->isName($filterArg->value, 'FILTER_VALIDATE_IP')) {
            return null;
        }

        if (! $this->getType($valueArg->value)->isString()->yes()) {
            return null;
        }

        return $this->buildMatcherCall(
            $extracted['expectCall'],
            $valueArg->value,
            'toBeIpAddress',
            [],
            $this->calculateNeedsNot($extracted['methodName'], $node)
        );
    }
}
