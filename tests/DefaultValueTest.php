<?php

declare(strict_types=1);

namespace Componenta\Stdlib\Tests;

use Componenta\Stdlib\DefaultValue;

it('exposes a marker for a missing default value', function (): void {
    expect(DefaultValue::None->name)->toBe('None');
});
