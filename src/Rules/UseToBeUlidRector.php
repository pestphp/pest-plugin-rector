<?php

declare(strict_types=1);

namespace Pest\Rector\Rules;

use Pest\Rector\AbstractRector;
use Pest\Rector\Concerns\ExpectChainValidation;
use Pest\Rector\ValueObject\CodeSample\CodeSample;
use Pest\Rector\ValueObject\RuleDefinition;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\Int_;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Expression;

final class UseToBeUlidRector extends AbstractRector
{
    use ExpectChainValidation;

    private const string ULID_PATTERN = '/^[0-9A-HJKMNP-TV-Z]{26}$/';

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Converts exact ULID regex checks to toBeUlid() matcher',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $value))->toBe(1);
expect(preg_match('/^[0-9A-HJKMNP-TV-Z]{26}$/', $value))->toBe(0);
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
expect($value)->toBeUlid();
expect($value)->not->toBeUlid();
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
        if (! $this->isExpectChain($node) || ! $this->isName($node->name, 'toBe')) {
            return null;
        }

        $expectCall = $this->getMatcherSubjectHolder($node);
        if (! $expectCall instanceof FuncCall || ! $this->isName($expectCall, 'expect') || ! $this->isMatcherAppliedDirectly($node)) {
            return null;
        }

        if (count($node->args) !== 1 || count($expectCall->args) !== 1) {
            return null;
        }

        $expectArg = $expectCall->args[0] ?? null;
        if (! $expectArg instanceof Arg || $expectArg->name instanceof Identifier || $expectArg->unpack) {
            return null;
        }

        $pregMatch = $expectArg->value;
        if (! $pregMatch instanceof FuncCall || ! $this->isName($pregMatch, 'preg_match') || count($pregMatch->args) !== 2) {
            return null;
        }

        [$patternArg, $subjectArg] = $pregMatch->args;
        if (! $patternArg instanceof Arg || $patternArg->name instanceof Identifier || $patternArg->unpack) {
            return null;
        }

        if (! $patternArg->value instanceof String_ || $patternArg->value->value !== self::ULID_PATTERN) {
            return null;
        }

        if (! $subjectArg instanceof Arg || $subjectArg->name instanceof Identifier || $subjectArg->unpack) {
            return null;
        }

        if (! $this->getType($subjectArg->value)->isString()->yes()) {
            return null;
        }

        $expectedArg = $node->args[0];
        if (! $expectedArg instanceof Arg || $expectedArg->name instanceof Identifier || $expectedArg->unpack || ! $expectedArg->value instanceof Int_) {
            return null;
        }

        if (! in_array($expectedArg->value->value, [0, 1], true)) {
            return null;
        }

        $needsNot = $this->calculateNeedsNot($expectedArg->value->value === 0 ? 'toBeFalse' : 'toBeTrue', $node);

        return $this->buildMatcherCall($expectCall, $subjectArg->value, 'toBeUlid', [], $needsNot);
    }
}
