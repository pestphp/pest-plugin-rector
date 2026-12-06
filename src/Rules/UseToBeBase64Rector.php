<?php

declare(strict_types=1);

namespace Pest\Rector\Rules;

use Pest\Rector\AbstractRector;
use Pest\Rector\Concerns\ExpectChainValidation;
use Pest\Rector\ValueObject\CodeSample\CodeSample;
use Pest\Rector\ValueObject\RuleDefinition;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\BinaryOp\BooleanAnd;
use PhpParser\Node\Expr\BinaryOp\Identical;
use PhpParser\Node\Expr\BinaryOp\NotIdentical;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Expression;

final class UseToBeBase64Rector extends AbstractRector
{
    use ExpectChainValidation;

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Converts strict Base64 round-trip checks to toBeBase64() matcher',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
expect(base64_decode($value, true) !== false && base64_encode(base64_decode($value, true)) === $value)->toBeTrue();
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
expect($value)->toBeBase64();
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
        if (! $this->isExpectChain($node) || ! $node->name instanceof Identifier || ! in_array($node->name->toString(), ['toBeTrue', 'toBeFalse'], true)) {
            return null;
        }

        if (! $this->isMatcherAppliedDirectly($node) || $node->args !== []) {
            return null;
        }

        $expectCall = $this->getMatcherSubjectHolder($node);
        if (! $expectCall instanceof FuncCall || ! $this->isName($expectCall, 'expect') || count($expectCall->args) !== 1) {
            return null;
        }

        $expectArgument = $expectCall->args[0] ?? null;
        if (! $expectArgument instanceof Arg || $expectArgument->name instanceof Identifier || $expectArgument->unpack || ! $expectArgument->value instanceof BooleanAnd) {
            return null;
        }

        $condition = $expectArgument->value;
        if (! $condition->left instanceof NotIdentical || ! $this->isFalse($condition->left->right) || ! $condition->right instanceof Identical) {
            return null;
        }

        $firstSubject = $this->base64DecodeSubject($condition->left->left);
        if (! $firstSubject instanceof Expr) {
            return null;
        }

        $roundTrip = $condition->right->left;
        $expectedSubject = $condition->right->right;
        if (! $roundTrip instanceof FuncCall || ! $this->isName($roundTrip, 'base64_encode') || count($roundTrip->args) !== 1) {
            return null;
        }

        $encodedArgument = $roundTrip->args[0] ?? null;
        if (! $encodedArgument instanceof Arg || $encodedArgument->name instanceof Identifier || $encodedArgument->unpack) {
            return null;
        }

        $secondSubject = $this->base64DecodeSubject($encodedArgument->value);
        if (! $secondSubject instanceof Expr || ! $this->sameSubject($firstSubject, $secondSubject) || ! $this->sameSubject($firstSubject, $expectedSubject)) {
            return null;
        }

        return $this->buildMatcherCall(
            $expectCall,
            $firstSubject,
            'toBeBase64',
            [],
            $this->calculateNeedsNot($node->name->toString(), $node)
        );
    }

    private function base64DecodeSubject(Node $node): ?Expr
    {
        if (! $node instanceof FuncCall || ! $this->isName($node, 'base64_decode') || count($node->args) !== 2) {
            return null;
        }

        [$subjectArgument, $strictArgument] = $node->args;
        if (! $subjectArgument instanceof Arg || $subjectArgument->name instanceof Identifier || $subjectArgument->unpack || ! $strictArgument instanceof Arg || $strictArgument->name instanceof Identifier || $strictArgument->unpack || ! $strictArgument->value instanceof ConstFetch || ! $this->isName($strictArgument->value, 'true')) {
            return null;
        }

        $subject = $subjectArgument->value;
        if (! $subject instanceof String_ && (! $subject instanceof Variable || ! is_string($subject->name))) {
            return null;
        }

        return $this->getType($subject)->isString()->yes() ? $subject : null;
    }

    private function sameSubject(Expr $first, Node $second): bool
    {
        if ($first instanceof Variable && $second instanceof Variable) {
            return is_string($first->name) && is_string($second->name) && $first->name === $second->name;
        }

        return $first instanceof String_ && $second instanceof String_ && $first->value === $second->value;
    }
}
