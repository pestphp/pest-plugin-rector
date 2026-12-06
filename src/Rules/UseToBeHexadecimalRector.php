<?php

declare(strict_types=1);

namespace Pest\Rector\Rules;

use Pest\Rector\AbstractRector;
use Pest\Rector\Concerns\ExpectChainValidation;
use Pest\Rector\ValueObject\CodeSample\CodeSample;
use Pest\Rector\ValueObject\RuleDefinition;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Stmt\Expression;

final class UseToBeHexadecimalRector extends AbstractRector
{
    use ExpectChainValidation;

    private const string FUNCTION_NAME = 'ctype_xdigit';

    private const string MATCHER_NAME = 'toBeHexadecimal';

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Converts ctype_xdigit() checks to toBeHexadecimal() matcher',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
expect(ctype_xdigit($value))->toBeTrue();
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
expect($value)->toBeHexadecimal();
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
        $extracted = $this->extractFunctionFromExpect($node, [self::FUNCTION_NAME]);
        if ($extracted === null) {
            return null;
        }

        $expectCall = $extracted['expectCall'];
        $funcCall = $extracted['funcCall'];
        if (count($expectCall->args) !== 1 || $node->args !== [] || count($funcCall->args) !== 1 || ! $this->isName($funcCall, self::FUNCTION_NAME)) {
            return null;
        }

        $expectArgument = $expectCall->args[0];
        if (! $expectArgument instanceof Arg || $expectArgument->name instanceof Identifier || $expectArgument->unpack) {
            return null;
        }

        $argument = $funcCall->args[0];
        if (! $argument instanceof Arg || $argument->name instanceof Identifier || $argument->unpack || ! $this->getType($argument->value)->isString()->yes()) {
            return null;
        }

        return $this->buildMatcherCall(
            $expectCall,
            $argument->value,
            self::MATCHER_NAME,
            [],
            $this->calculateNeedsNot($extracted['methodName'], $node)
        );
    }
}
