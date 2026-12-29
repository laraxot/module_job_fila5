<?php

declare(strict_types=1);

namespace Modules\Job\Tests\Unit;

use Modules\Job\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Guardia driver code: default database per default/pulse/exports anche quando
 * QUEUE_CONNECTION cambia; il passaggio a Redis e' per-connection da env
 * (QUEUE_PULSE_DRIVER / QUEUE_EXPORTS_DRIVER), mai un effetto collaterale.
 * retry_after exports deve restare sopra il timeout export (900s).
 */
it('connessioni pulse/exports: driver database di default, retry_after coerenti', function (): void {
    Assert::assertSame('database', config('queue.connections.pulse.driver'));
    Assert::assertSame('database', config('queue.connections.exports.driver'));
    Assert::assertGreaterThan(900, config()->integer('queue.connections.exports.retry_after'));
    Assert::assertSame('database-uuids', config('queue.failed.driver'));
});

it('cache/session: default codice database, session cookie sicuri in production', function (): void {
    Assert::assertContains(config('cache.default'), ['database', 'redis', 'file', 'array']);
    Assert::assertContains(config('session.driver'), ['database', 'redis', 'file', 'array']);
    if (app()->environment('production')) {
        Assert::assertTrue((bool) config('session.encrypt'));
        Assert::assertTrue((bool) config('session.secure'));
    }
    Assert::assertTrue((bool) config('session.http_only'));
});
