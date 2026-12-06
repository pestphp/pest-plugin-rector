<?php

declare(strict_types=1);

use Pest\Rector\Interop\SemanticIssueMapper;
use Pest\Rector\Registry\PestSemanticIssues;
use Pest\Rector\Rules\ConvertBeforeAllInDescribeRector;
use Pest\Rector\ValueObject\PestSemanticAutofixStrategy;
use Pest\Rector\ValueObject\PestSemanticFixability;
use Pest\Rector\ValueObject\PestSemanticSafetyLevel;

it('offers lifecycle hook conversions for review', function (string $identifier): void {
    $candidates = new SemanticIssueMapper()->resolveCandidatesForDiagnostic($identifier);

    expect($candidates)->toHaveCount(1);
    expect($candidates[0]->rectorClass)->toBe(ConvertBeforeAllInDescribeRector::class);
    expect($candidates[0]->isAutoFixable())->toBeFalse();
    expect($candidates[0]->toArray())->toMatchArray([
        'fixability' => PestSemanticFixability::ASSISTED,
        'safetyLevel' => PestSemanticSafetyLevel::REVIEW_REQUIRED,
        'autofixStrategy' => PestSemanticAutofixStrategy::REVIEW_HINT,
    ]);
})->with([
    PestSemanticIssues::BEFORE_ALL_IN_DESCRIBE,
    PestSemanticIssues::AFTER_ALL_IN_DESCRIBE,
]);
