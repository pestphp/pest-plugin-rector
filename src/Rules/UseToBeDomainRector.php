<?php

declare(strict_types=1);

namespace Pest\Rector\Rules;

use Pest\Rector\AbstractRector;
use Pest\Rector\Concerns\ExpectChainValidation;
use Pest\Rector\ValueObject\CodeSample\CodeSample;
use Pest\Rector\ValueObject\RuleDefinition;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\BinaryOp\BooleanAnd;
use PhpParser\Node\Expr\BinaryOp\NotIdentical;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Expression;

final class UseToBeDomainRector extends AbstractRector
{
    use ExpectChainValidation;

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Converts exact hostname domain checks to toBeDomain() matcher',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->toBeTrue();
expect(filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false && str_contains($domain, '.'))->toBeFalse();
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
expect($domain)->toBeDomain();
expect($domain)->not->toBeDomain();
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
        if (! $this->isExpectChain($node) || ! $this->isNames($node->name, ['toBeTrue', 'toBeFalse']) || ! $this->isMatcherAppliedDirectly($node) || $node->args !== []) {
            return null;
        }

        $expectCall = $this->getMatcherSubjectHolder($node);
        if (! $expectCall instanceof FuncCall || ! $this->isName($expectCall, 'expect') || count($expectCall->args) !== 1) {
            return null;
        }

        $expectArg = $expectCall->args[0] ?? null;
        if (! $expectArg instanceof Arg || $expectArg->name instanceof Identifier || $expectArg->unpack || ! $expectArg->value instanceof BooleanAnd) {
            return null;
        }

        $filterCheck = $expectArg->value->left;
        if (! $filterCheck instanceof NotIdentical || ! $this->isFalse($filterCheck->right) || ! $filterCheck->left instanceof FuncCall) {
            return null;
        }

        $filterCall = $filterCheck->left;
        if (! $this->isName($filterCall, 'filter_var') || count($filterCall->args) !== 3) {
            return null;
        }

        [$domainArg, $filterArg, $flagsArg] = $filterCall->args;
        if (! $domainArg instanceof Arg || $domainArg->name instanceof Identifier || $domainArg->unpack || ! $domainArg->value instanceof Variable || ! is_string($domainArg->value->name)) {
            return null;
        }

        if (! $filterArg instanceof Arg || $filterArg->name instanceof Identifier || $filterArg->unpack || ! $filterArg->value instanceof ConstFetch || ! $this->isName($filterArg->value, 'FILTER_VALIDATE_DOMAIN')) {
            return null;
        }

        if (! $flagsArg instanceof Arg || $flagsArg->name instanceof Identifier || $flagsArg->unpack || ! $flagsArg->value instanceof ConstFetch || ! $this->isName($flagsArg->value, 'FILTER_FLAG_HOSTNAME')) {
            return null;
        }

        $containsCall = $expectArg->value->right;
        if (! $containsCall instanceof FuncCall || ! $this->isName($containsCall, 'str_contains') || count($containsCall->args) !== 2) {
            return null;
        }

        [$haystackArg, $needleArg] = $containsCall->args;
        if (! $haystackArg instanceof Arg || $haystackArg->name instanceof Identifier || $haystackArg->unpack || ! $haystackArg->value instanceof Variable || $haystackArg->value->name !== $domainArg->value->name) {
            return null;
        }

        if (! $needleArg instanceof Arg || $needleArg->name instanceof Identifier || $needleArg->unpack || ! $needleArg->value instanceof String_ || $needleArg->value->value !== '.') {
            return null;
        }

        if (! $this->getType($domainArg->value)->isString()->yes()) {
            return null;
        }

        return $this->buildMatcherCall(
            $expectCall,
            $domainArg->value,
            'toBeDomain',
            [],
            $this->calculateNeedsNot($this->isName($node->name, 'toBeFalse') ? 'toBeFalse' : 'toBeTrue', $node)
        );
    }
}
