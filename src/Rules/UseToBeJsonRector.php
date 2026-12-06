<?php

declare(strict_types=1);

namespace Pest\Rector\Rules;

use Pest\Rector\AbstractRector;
use Pest\Rector\ValueObject\CodeSample\CodeSample;
use Pest\Rector\ValueObject\RuleDefinition;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\BinaryOp\Identical;
use PhpParser\Node\Expr\BinaryOp\NotIdentical;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\PropertyFetch;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar\String_;

final class UseToBeJsonRector extends AbstractRector
{
    // @codeCoverageIgnoreStart
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Converts json_decode() null checks to toBeJson() matcher',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
expect(json_decode($string) !== null)->toBeTrue();
expect(json_decode($json) === null)->toBeFalse();
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
expect($string)->toBeJson();
expect($json)->toBeJson();
CODE_SAMPLE
                ),
            ]
        );
    }

    // @codeCoverageIgnoreEnd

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
        if (! $this->isExpectChain($node)) {
            return null;
        }

        if (! $node->name instanceof Identifier) {
            return null;
        }

        $methodName = $node->name->name;

        if ($methodName !== 'toBeTrue' && $methodName !== 'toBeFalse') {
            return null;
        }

        $expectCall = $this->getExpectFuncCall($node);
        if (! $expectCall instanceof FuncCall) {
            return null;
        }

        if (! isset($expectCall->args[0])) {
            return null;
        }

        $arg = $expectCall->args[0];
        if (! $arg instanceof Arg) {
            return null;
        }

        $comparison = $arg->value;
        $isNotIdentical = $comparison instanceof NotIdentical;
        $isIdentical = $comparison instanceof Identical;

        if (! $isNotIdentical && ! $isIdentical) {
            return null;
        }

        /** @var Identical|NotIdentical $comparison */
        $jsonDecodeCall = $this->extractJsonDecodeCall($comparison);
        if (! $jsonDecodeCall instanceof FuncCall) {
            return null;
        }

        if (count($jsonDecodeCall->args) !== 1) {
            return null;
        }

        $stringArg = $jsonDecodeCall->args[0];
        if (! $stringArg instanceof Arg || ! $stringArg->value instanceof String_) {
            return null;
        }

        if (json_decode($stringArg->value->value) === null || json_last_error() !== JSON_ERROR_NONE) {
            return null;
        }

        if (! $this->getType($stringArg->value)->isString()->yes()) {
            return null;
        }

        $expectsValidJson = ($isNotIdentical && $methodName === 'toBeTrue')
            || ($isIdentical && $methodName === 'toBeFalse');

        if ($this->hasNotModifier($node)) {
            $expectsValidJson = ! $expectsValidJson;
        }

        $expectCall->args[0] = new Arg($stringArg->value);

        if (! $expectsValidJson) {
            $notProperty = new PropertyFetch($expectCall, 'not');

            return new MethodCall($notProperty, 'toBeJson');
        }

        return new MethodCall($expectCall, 'toBeJson');
    }

    private function isNull(Node $node): bool
    {
        return $node instanceof ConstFetch
            && mb_strtolower($node->name->toString()) === 'null';
    }

    private function extractJsonDecodeCall(Identical|NotIdentical $comparison): ?FuncCall
    {
        $funcCall = null;

        if ($comparison->left instanceof FuncCall && $this->isNull($comparison->right)) {
            $funcCall = $comparison->left;
        } elseif ($comparison->right instanceof FuncCall && $this->isNull($comparison->left)) {
            $funcCall = $comparison->right;
        }

        if (! $funcCall instanceof FuncCall) {
            return null;
        }

        if (! $funcCall->name instanceof Name) {
            return null;
        }

        if ($funcCall->name->toString() !== 'json_decode') {
            return null;
        }

        return $funcCall;
    }
}
