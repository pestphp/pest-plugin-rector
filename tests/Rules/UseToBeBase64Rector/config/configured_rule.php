<?php

declare(strict_types=1);

use Pest\Rector\Rules\UseToBeBase64Rector;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(UseToBeBase64Rector::class);
};
