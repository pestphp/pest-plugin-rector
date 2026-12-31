<?php

declare(strict_types=1);

use Pest\Rector\AbstractRector;
use Pest\Rector\Rules\ChainExpectCallsRector;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Stmt\ClassMethod;
use PhpParser\Node\Stmt\Nop;
use Rector\PhpParser\Enum\NodeGroup;

test('statement helpers support every Rector statement-aware node', function (): void {
    $rector = new ReflectionClass(ChainExpectCallsRector::class)->newInstanceWithoutConstructor();
    $getStatements = new ReflectionMethod(AbstractRector::class, 'getStatements');
    $setStatements = new ReflectionMethod(AbstractRector::class, 'setStatements');

    foreach (NodeGroup::STMTS_AWARE as $class) {
        $node = new ReflectionClass($class)->newInstanceWithoutConstructor();
        $original = [new Nop];
        $replacement = [new Nop, new Nop];

        $node->stmts = $original;

        expect($getStatements->invoke($rector, $node))->toBe($original);

        $setStatements->invoke($rector, $node, $replacement);

        expect($getStatements->invoke($rector, $node))->toBe($replacement);
    }
});

test('statement helpers leave unsupported nodes and nullable statement lists intact', function (): void {
    $rector = new ReflectionClass(ChainExpectCallsRector::class)->newInstanceWithoutConstructor();
    $getStatements = new ReflectionMethod(AbstractRector::class, 'getStatements');
    $setStatements = new ReflectionMethod(AbstractRector::class, 'setStatements');
    $node = new Variable('subject');
    $method = new ClassMethod('abstractMethod', ['stmts' => null]);

    expect($getStatements->invoke($rector, $node))->toBeNull()
        ->and($getStatements->invoke($rector, $method))->toBeNull();

    $setStatements->invoke($rector, $node, [new Nop]);

    expect(property_exists($node, 'stmts'))->toBeFalse();
});
