<?php

namespace Library {
    final class Plan
    {
        public function repeat(int $delay): void {}
    }

    function test(string $name, \Closure $callback): Plan
    {
        return new Plan();
    }

    test('a library callback', static function (): void {})->repeat(0);
    \test('a Pest callback', function (): void {})->repeat(0);
}

namespace Consumer {
    use function Library\test;

    test('an imported library callback', static function (): void {})->repeat(0);
    it('a Pest callback using PHP fallback', function (): void {})->repeat(0);
}
-----
<?php

namespace Library {
    final class Plan
    {
        public function repeat(int $delay): void {}
    }

    function test(string $name, \Closure $callback): Plan
    {
        return new Plan();
    }

    test('a library callback', static function (): void {})->repeat(0);
    \test('a Pest callback', function (): void {})->repeat(1);
}

namespace Consumer {
    use function Library\test;

    test('an imported library callback', static function (): void {})->repeat(0);
    it('a Pest callback using PHP fallback', function (): void {})->repeat(1);
}
