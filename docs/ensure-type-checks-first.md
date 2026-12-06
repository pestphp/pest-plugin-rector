# Ensure type checks first

`EnsureTypeChecksFirstRector` is available as an opt-in rule. It can change which assertion runs first and therefore change failure order. It is not included in the default coding-style set.

Enable it explicitly when assertion order is safe to change:

```php
use Pest\Rector\Rules\EnsureTypeChecksFirstRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([
        EnsureTypeChecksFirstRector::class,
    ]);
```

The rule skips chains with unknown or custom matchers, debugging or subject-changing operations, and arguments it cannot establish as side-effect-free. It also skips separate assertions whose subject expression may have effects. Review the diff after enabling it, especially if your project registers custom expectations.
