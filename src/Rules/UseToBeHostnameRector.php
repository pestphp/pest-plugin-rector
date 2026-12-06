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
use PhpParser\Node\Stmt\Expression;

final class UseToBeHostnameRector extends AbstractRector
{
    use ExpectChainValidation;

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Converts FILTER_VALIDATE_DOMAIN hostname checks to toBeHostname() matcher',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
expect(filter_var($value, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))->not->toBeFalse();
expect(filter_var($value, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))->toBeFalse();
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
expect($value)->toBeHostname();
expect($value)->not->toBeHostname();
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
        return [Expression::class];
    }

    /**
     * @param  Expression  $node
     */
    public function refactor(Node $node): ?Node
    {
        if (! $node->expr instanceof MethodCall) {
            return null;
        }

        $replacement = $this->refactorMatcher($node->expr);
        if (! $replacement instanceof MethodCall) {
            return null;
        }

        $node->expr = $replacement;

        return $node;
    }

    private function refactorMatcher(MethodCall $node): ?MethodCall
    {
        $extracted = $this->extractFunctionFromExpect($node, ['filter_var'], ['toBeFalse']);
        if ($extracted === null || $node->args !== [] || count($extracted['expectCall']->args) !== 1) {
            return null;
        }

        $expectArg = $extracted['expectCall']->args[0] ?? null;
        if (! $expectArg instanceof Arg || $expectArg->name instanceof Identifier || $expectArg->unpack) {
            return null;
        }

        $funcCall = $extracted['funcCall'];
        if (! $this->isName($funcCall, 'filter_var') || count($funcCall->args) !== 3) {
            return null;
        }

        [$valueArg, $filterArg, $flagsArg] = $funcCall->args;
        if (! $valueArg instanceof Arg || $valueArg->name instanceof Identifier || $valueArg->unpack) {
            return null;
        }

        if (! $filterArg instanceof Arg || $filterArg->name instanceof Identifier || $filterArg->unpack) {
            return null;
        }

        if (! $flagsArg instanceof Arg || $flagsArg->name instanceof Identifier || $flagsArg->unpack) {
            return null;
        }

        if (! $filterArg->value instanceof ConstFetch || ! $this->isName($filterArg->value, 'FILTER_VALIDATE_DOMAIN')) {
            return null;
        }

        if (! $flagsArg->value instanceof ConstFetch || ! $this->isName($flagsArg->value, 'FILTER_FLAG_HOSTNAME')) {
            return null;
        }

        if (! $this->getType($valueArg->value)->isString()->yes()) {
            return null;
        }

        return $this->buildMatcherCall(
            $extracted['expectCall'],
            $valueArg->value,
            'toBeHostname',
            [],
            $this->calculateNeedsNot($extracted['methodName'], $node)
        );
    }
}
