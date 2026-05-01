<?php

use App\Services\LiveProduction\ProfileBasedSource;

beforeEach(function () {
    $this->source = new ProfileBasedSource(base_path('docs/live-production-data.json'));
});

it('loads 288 points', function () {
    $points = $this->source->recent(new DateTimeImmutable('2026-04-04 12:00:00'), 288);
    expect($points)->toHaveCount(288);
});

it('returns 0 kW at midnight', function () {
    $current = $this->source->current(new DateTimeImmutable('2026-04-04 00:00:00'));
    expect($current['kw'])->toBe(0.0);
});

it('returns peak production around solar noon', function () {
    $current = $this->source->current(new DateTimeImmutable('2026-04-04 13:00:00'));
    expect($current['kw'])->toBeGreaterThan(5.0);
});

it('label is exposed for display', function () {
    $current = $this->source->current(new DateTimeImmutable('2026-04-04 13:00:00'));
    expect($current['label'])->toContain('6 kWc');
});

it('recent returns last N points ending at current time', function () {
    $points = $this->source->recent(new DateTimeImmutable('2026-04-04 13:00:00'), 40);
    expect($points)->toHaveCount(40);
    expect(end($points))->toBeGreaterThan(5.0);
});
