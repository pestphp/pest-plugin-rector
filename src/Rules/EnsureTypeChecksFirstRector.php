<?php

declare(strict_types=1);

namespace Pest\Rector\Rules;

use Pest\Rector\AbstractRector;
use Pest\Rector\ValueObject\CodeSample\CodeSample;
use Pest\Rector\ValueObject\RuleDefinition;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\ArgPlaceholder;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt\Expression;
use PhpParser\Node\VariadicPlaceholder;
use Rector\PhpParser\Enum\NodeGroup;

final class EnsureTypeChecksFirstRector extends AbstractRector
{
    /**
     * @var string[]
     */
    public static array $typeMatchers = [
        'toBeInt', 'toBeString', 'toBeArray', 'toBeFloat', 'toBeBool',
        'toBeNull', 'toBeInstanceOf', 'toBeNumeric', 'toBeIterable',
        'toBeCallable', 'toBeObject', 'toBeScalar', 'toBeResource',
    ];

    /**
     * @var string[]
     */
    public static array $prefixModifiers = ['not'];

    // @codeCoverageIgnoreStart
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Ensure type-check matchers (e.g. toBeInt, toBeInstanceOf) appear before value assertions in expect() chains and consecutive expects',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
expect($a)->toBe(10)->toBeInt();
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
expect($a)->toBeInt()->toBe(10);
CODE_SAMPLE
                ),
                new CodeSample(
                    <<<'CODE_SAMPLE'
expect($a)->toBe(10);
expect($a)->toBeInt();
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
expect($a)->toBeInt();
expect($a)->toBe(10);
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
        return NodeGroup::STMTS_AWARE;
    }

    public function refactor(Node $node): ?Node
    {
        $stmts = $this->getStatements($node);
        if ($stmts === null) {
            return null;
        }

        $hasChanged = false;

        foreach ($stmts as $key => $stmt) {
            if (! is_int($key)) {
                continue;
            }

            if (! $stmt instanceof Expression) {
                continue;
            }

            if (! $stmt->expr instanceof MethodCall) {
                continue;
            }

            $methodCall = $stmt->expr;
            if (! $this->isExpectChain($methodCall)) {
                continue;
            }

            if ($this->hasUnsafeChainOperation($methodCall)) {
                continue;
            }

            $methods = $this->collectChainMethods($methodCall);
            if ($methods === []) {
                continue;
            }

            if (! $this->hasOnlySafeMatchersAndArguments($methods)) {
                continue;
            }

            $newMethods = $this->reorderWithinSubjectSegments($methods);

            if ($newMethods !== $methods) {
                $root = $this->getExpectChainRoot($methodCall);
                if (! $root instanceof Expr) {
                    continue;
                }

                $stmt->expr = $this->rebuildMethodChain($root, $newMethods);
                $hasChanged = true;

                continue;
            }

            if (isset($stmts[$key + 1]) && $stmts[$key + 1] instanceof Expression) {
                $next = $stmts[$key + 1];
                if (! $next->expr instanceof MethodCall) {
                    continue;
                }

                $nextMethodCall = $next->expr;
                if ($this->isExpectChain($nextMethodCall) && ! $this->hasNotModifier($nextMethodCall)) {
                    $firstArg = $this->getExpectArgument($methodCall);
                    $secondArg = $this->getExpectArgument($nextMethodCall);
                    if ($firstArg instanceof Expr && $secondArg instanceof Expr
                        && $this->isSafeExpression($firstArg)
                        && $this->isSafeExpression($secondArg)
                        && $this->nodeComparator->areNodesEqual($firstArg, $secondArg)
                    ) {
                        $nextMethods = $this->collectChainMethods($nextMethodCall);
                        if (! $this->hasOnlySafeMatchersAndArguments($nextMethods)) {
                            continue;
                        }

                        $firstPartition = $this->partitionTypeAndNonType($methods);
                        $secondPartition = $this->partitionTypeAndNonType($nextMethods);

                        $firstHasOnlyNonType = $firstPartition['type'] === [] && $firstPartition['non_type'] !== [];
                        $secondHasType = $secondPartition['type'] !== [];

                        $firstIsSafe = true;
                        foreach ($firstPartition['non_type'] as $nm) {
                            $name = $this->resolveMethodName($nm);
                            if ($name !== null && ! $this->isSafeNonTypeMatcher($name)) {
                                $firstIsSafe = false;
                                break;
                            }
                        }

                        if ($firstHasOnlyNonType && $secondHasType && $firstIsSafe) {
                            $stmts[$key] = $next;
                            $stmts[$key + 1] = $stmt;
                            $hasChanged = true;
                        }
                    }
                }
            }
        }

        if (! $hasChanged) {
            return null;
        }

        $this->setStatements($node, array_values($stmts));

        return $node;
    }

    /**
     * @param  array{name: Expr|Identifier|string, args: array<Arg|VariadicPlaceholder|ArgPlaceholder>}  $method
     */
    private function resolveMethodName(array $method): ?string
    {
        $nameValue = $method['name'];

        return $nameValue instanceof Node ? $this->getName($nameValue) : $nameValue;
    }

    /**
     * @param  array<array{name: Expr|Identifier|string, args: array<Arg|VariadicPlaceholder|ArgPlaceholder>}>  $methods
     * @return array<array<array{name: Expr|Identifier|string, args: array<Arg|VariadicPlaceholder|ArgPlaceholder>}>>
     */
    private function groupIntoUnits(array $methods): array
    {
        $units = [];
        $pending = [];

        foreach ($methods as $m) {
            $pending[] = $m;

            if (! in_array($this->resolveMethodName($m), self::$prefixModifiers, true)) {
                $units[] = $pending;
                $pending = [];
            }
        }

        if ($pending !== []) {
            $units[] = $pending;
        }

        return $units;
    }

    /**
     * @param  array<array{name: Expr|Identifier|string, args: array<Arg|VariadicPlaceholder|ArgPlaceholder>}>  $unit
     */
    private function isTypeUnit(array $unit): bool
    {
        $last = end($unit);

        if ($last === false) {
            return false;
        }

        $name = $this->resolveMethodName($last);

        return $name !== null && $this->isTypeMatcherName($name);
    }

    /**
     * @param  array<array{name: Expr|Identifier|string, args: array<Arg|VariadicPlaceholder|ArgPlaceholder>}>  $methods
     * @return array{type: array<array{name: Expr|Identifier|string, args: array<Arg|VariadicPlaceholder|ArgPlaceholder>}>, non_type: array<array{name: Expr|Identifier|string, args: array<Arg|VariadicPlaceholder|ArgPlaceholder>}>}
     */
    private function partitionTypeAndNonType(array $methods): array
    {
        $type = [];
        $nonType = [];

        foreach ($methods as $m) {
            $name = $this->resolveMethodName($m);

            if ($name !== null && $this->isTypeMatcherName($name)) {
                $type[] = $m;
            } else {
                $nonType[] = $m;
            }
        }

        return ['type' => $type, 'non_type' => $nonType];
    }

    private function isTypeMatcherName(string $name): bool
    {
        return in_array($name, self::$typeMatchers, true);
    }

    /**
     * @see https://pestphp.com/docs/expectations
     * @see https://pestphp.com/docs/higher-order-testing#content-higher-order-expectations
     */
    private function isSafeNonTypeMatcher(string $name): bool
    {
        return in_array(
            $name,
            [
                'toBe', 'toContain', 'toContainOnlyInstancesOf', 'toEndWith',
                'toEqual', 'toHaveCount', 'toHaveKey', 'toHaveKeys', 'toMatch',
                'toMatchArray', 'toMatchObject', 'toStartWith', 'toThrow', 'not',
            ],
            true
        );
    }

    /**
     * @param  array<array{name: Expr|Identifier|string, args: array<Arg|VariadicPlaceholder|ArgPlaceholder>}>  $methods
     */
    private function hasOnlySafeMatchersAndArguments(array $methods): bool
    {
        foreach ($methods as $method) {
            $name = $this->resolveMethodName($method);

            if ($name === null || (! $this->isTypeMatcherName($name) && ! $this->isSafeNonTypeMatcher($name))) {
                return false;
            }

            foreach ($method['args'] as $argument) {
                if (! $argument instanceof Arg || ! $this->isSafeExpression($argument->value)) {
                    return false;
                }
            }
        }

        return true;
    }

    private function isSafeExpression(Expr $expression): bool
    {
        return $expression instanceof Variable
            || $expression instanceof Scalar
            || $expression instanceof ConstFetch
            || ($expression instanceof ClassConstFetch
                && $expression->class instanceof Name
                && $expression->name instanceof Identifier
                && mb_strtolower($expression->name->toString()) === 'class');
    }

    private function hasUnsafeChainOperation(MethodCall $methodCall): bool
    {
        $unsafeOperations = ['and', 'dd', 'ddUnless', 'ddWhen', 'each', 'json', 'match', 'ray', 'sequence', 'unless', 'when'];
        if ($this->hasUnsafeMatcherName($methodCall, $unsafeOperations)) {
            return true;
        }

        $current = $methodCall->var;

        while ($current instanceof MethodCall) {
            if ($this->hasUnsafeMatcherName($current, $unsafeOperations)) {
                return true;
            }

            $current = $current->var;
        }

        return false;
    }

    /**
     * @param  list<string>  $unsafeOperations
     */
    private function hasUnsafeMatcherName(MethodCall $methodCall, array $unsafeOperations): bool
    {
        $name = $this->resolveMethodName([
            'name' => $methodCall->name,
            'args' => $methodCall->args,
        ]);

        return $name === null || in_array($name, $unsafeOperations, true);
    }

    /**
     * @param  array<array{name: Expr|Identifier|string, args: array<Arg|VariadicPlaceholder|ArgPlaceholder>}>  $methods
     * @return array<array{name: Expr|Identifier|string, args: array<Arg|VariadicPlaceholder|ArgPlaceholder>}>
     */
    private function reorderWithinSubjectSegments(array $methods): array
    {
        $result = [];
        /** @var array<array{name: Expr|Identifier|string, args: array<Arg|VariadicPlaceholder|ArgPlaceholder>}> $segment */
        $segment = [];

        $flushSegment = function () use (&$segment, &$result): void {
            $keepAsIs = function () use (&$segment, &$result): void {
                foreach ($segment as $m) {
                    $result[] = $m;
                }

                $segment = [];
            };

            foreach ($segment as $sm) {
                $name = $this->resolveMethodName($sm);

                if ($name === 'each') {
                    $keepAsIs();

                    return;
                }

                if ($name !== null && ! $this->isTypeMatcherName($name) && ! $this->isSafeNonTypeMatcher($name)) {
                    $keepAsIs();

                    return;
                }
            }

            $units = $this->groupIntoUnits($segment);

            $typeUnits = [];
            $nonTypeUnits = [];

            foreach ($units as $unit) {
                if ($this->isTypeUnit($unit)) {
                    $typeUnits[] = $unit;
                } else {
                    $nonTypeUnits[] = $unit;
                }
            }

            if ($typeUnits === [] || $nonTypeUnits === []) {
                $keepAsIs();

                return;
            }

            $needsReorder = false;
            $foundNonType = false;

            foreach ($units as $unit) {
                if ($this->isTypeUnit($unit)) {
                    if ($foundNonType) {
                        $needsReorder = true;

                        break;
                    }
                } else {
                    $foundNonType = true;
                }
            }

            if ($needsReorder) {
                $foundType = false;
                $foundNonAfterType = false;

                foreach ($units as $unit) {
                    if ($this->isTypeUnit($unit)) {
                        if ($foundNonAfterType) {
                            $needsReorder = false;

                            break;
                        }

                        $foundType = true;
                    } elseif ($foundType) {
                        $foundNonAfterType = true;
                    }
                }
            }

            if (! $needsReorder) {
                $keepAsIs();

                return;
            }

            foreach (array_merge($typeUnits, $nonTypeUnits) as $unit) {
                foreach ($unit as $m) {
                    $result[] = $m;
                }
            }

            $segment = [];
        };

        foreach ($methods as $m) {
            if (in_array($this->resolveMethodName($m), ['and', 'json'], true)) {
                if ($segment !== []) {
                    $flushSegment();
                }

                $result[] = $m;

                continue;
            }

            $segment[] = $m;
        }

        if ($segment !== []) {
            $flushSegment();
        }

        return $result;
    }
}
