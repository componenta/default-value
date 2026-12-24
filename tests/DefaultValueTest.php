<?php

declare(strict_types=1);

namespace Componenta\Stdlib\Tests;

use Componenta\Stdlib\DefaultValue;

it('exposes exactly one marker for a missing default value', function (): void {
    expect(DefaultValue::cases())->toBe([DefaultValue::None])
        ->and(DefaultValue::None->name)->toBe('None');
});
