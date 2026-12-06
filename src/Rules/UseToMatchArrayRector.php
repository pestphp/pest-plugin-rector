<?php

declare(strict_types=1);

namespace Pest\Rector\Rules;

use Pest\Rector\AbstractRector;
use Pest\Rector\ValueObject\CodeSample\CodeSample;
use Pest\Rector\ValueObject\RuleDefinition;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\ArrayDimFetch;
use PhpParser\Node\Expr\ArrayItem;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\Float_;
use PhpParser\Node\Scalar\Int_;
use PhpParser\Node\Scalar\String_;
use PhpParser\Node\Stmt\Expression;
use Rector\PhpParser\Enum\NodeGroup;

final class UseToMatchArrayRector extends AbstractRector
{
    // @codeCoverageIgnoreStart
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Converts multiple array element assertions to toMatchArray() matcher',
            [
                new CodeSample(
                    <<<'CODE_SAMPLE'
expect($array['name'])->toEqual('Nuno');
expect($array['email'])->toEqual('nuno@example.com');
CODE_SAMPLE
                    ,
                    <<<'CODE_SAMPLE'
expect($array)->toMatchArray(['name' => 'Nuno', 'email' => 'nuno@example.com']);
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

        $newStmts = [];
        $i = 0;

        while ($i < count($stmts)) {
            $stmt = $stmts[$i];

            if (! $stmt instanceof Expression) {
                $newStmts[] = $stmt;
                $i++;

                continue;
            }

            $firstExpect = $stmt->expr;

            if (! $firstExpect instanceof MethodCall || ! $this->isExpectChain($firstExpect)) {
                $newStmts[] = $stmt;
                $i++;

                continue;
            }

            $firstArray = $this->getArrayFromExpect($firstExpect);
            if (! $firstArray instanceof Node) {
                $newStmts[] = $stmt;
                $i++;

                continue;
            }

            if (! $firstArray instanceof Variable || ! is_string($firstArray->name)) {
                $newStmts[] = $stmt;
                $i++;

                continue;
            }

            $firstArrayType = $this->getType($firstArray);
            if (! $firstArrayType->isArray()->yes()) {
                $newStmts[] = $stmt;
                $i++;

                continue;
            }

            $firstMethod = $this->getAssertionMethod($firstExpect);
            if ($firstMethod === null || $this->hasNotModifier($firstExpect)) {
                $newStmts[] = $stmt;
                $i++;

                continue;
            }

            $expectations = [
                [
                    'key' => $this->getArrayKey($this->getExpectArgument($firstExpect)),
                    'value' => $this->getExpectedValue($firstExpect),
                    'method' => $firstMethod,
                ],
            ];

            $j = $i + 1;

            while ($j < count($stmts)) {
                $nextStmt = $stmts[$j];

                if (! $nextStmt instanceof Expression) {
                    break;
                }

                $nextExpect = $nextStmt->expr;

                if (! $nextExpect instanceof MethodCall || ! $this->isExpectChain($nextExpect)) {
                    break;
                }

                $nextArray = $this->getArrayFromExpect($nextExpect);

                if (! $nextArray instanceof Expr || ! $this->nodeComparator->areNodesEqual($firstArray, $nextArray)) {
                    break;
                }

                $method = $this->getAssertionMethod($nextExpect);
                if ($method === null || $this->hasNotModifier($nextExpect)) {
                    break;
                }

                $expectations[] = [
                    'key' => $this->getArrayKey($this->getExpectArgument($nextExpect)),
                    'value' => $this->getExpectedValue($nextExpect),
                    'method' => $method,
                ];

                $j++;
            }

            if (count($expectations) >= 2 && $this->allValidExpectations($expectations)) {
                $arrayItems = [];
                foreach ($expectations as $expectation) {
                    if (! $expectation['value'] instanceof Expr) {
                        continue;
                    }

                    $arrayItems[] = new ArrayItem(
                        $expectation['value'],
                        $expectation['key']
                    );
                }

                $matchArray = new Array_($arrayItems);

                $expectCall = $this->getExpectFuncCall($firstExpect);
                if ($expectCall instanceof FuncCall) {
                    $expectCall->args = [new Arg($firstArray)];

                    $newMethodCall = new MethodCall(
                        $expectCall,
                        new Identifier('toMatchArray'),
                        [new Arg($matchArray)]
                    );

                    $newExpression = new Expression($newMethodCall);
                    $this->copyComments(array_slice($stmts, $i, $j - $i), $newExpression);

                    $newStmts[] = $newExpression;
                    $hasChanged = true;
                }

                $i = $j;
            } else {
                $newStmts[] = $stmt;
                $i++;
            }
        }

        if (! $hasChanged) {
            return null;
        }

        $this->setStatements($node, $newStmts);

        return $node;
    }

    private function getArrayFromExpect(MethodCall $methodCall): ?Expr
    {
        $expectArg = $this->getExpectArgument($methodCall);

        if ($expectArg instanceof ArrayDimFetch) {
            return $expectArg->var;
        }

        return null;
    }

    private function getArrayKey(?Node $node): ?Expr
    {
        if ($node instanceof ArrayDimFetch) {
            return $node->dim;
        }

        return null;
    }

    private function getExpectedValue(MethodCall $methodCall): ?Expr
    {
        if (count($methodCall->args) !== 1) {
            return null;
        }

        $arg = $methodCall->args[0];
        if (! $arg instanceof Arg || $arg->name instanceof Identifier || $arg->unpack) {
            return null;
        }

        $value = $arg->value;

        if (! $value instanceof Int_ && ! $value instanceof Float_ && ! $value instanceof String_ && (! $value instanceof ConstFetch || ! $this->isNames($value, ['true', 'false', 'null']))) {
            return null;
        }

        return $value;
    }

    private function getAssertionMethod(MethodCall $methodCall): ?string
    {
        if (! $this->isName($methodCall->name, 'toEqual') || ! $methodCall->var instanceof FuncCall || ! $this->isName($methodCall->var, 'expect') || count($methodCall->var->args) !== 1) {
            return null;
        }

        $arg = $methodCall->var->args[0];
        if (! $arg instanceof Arg || $arg->name instanceof Identifier || $arg->unpack || ! $arg->value instanceof ArrayDimFetch || ! $arg->value->dim instanceof Expr) {
            return null;
        }

        if (! $this->getType($arg->value->var)->hasOffsetValueType($this->getType($arg->value->dim))->yes()) {
            return null;
        }

        return 'toEqual';
    }

    /**
     * @param  array<array{key: Expr|null, value: Expr|null, method: string|null}>  $expectations
     */
    private function allValidExpectations(array $expectations): bool
    {
        $seen = [];

        foreach ($expectations as $expectation) {
            $key = $expectation['key'];
            if ((! $key instanceof Int_ && ! $key instanceof String_) || $expectation['value'] === null || isset($seen[$key->value])) {
                return false;
            }

            $seen[$key->value] = true;
        }

        return true;
    }
}
