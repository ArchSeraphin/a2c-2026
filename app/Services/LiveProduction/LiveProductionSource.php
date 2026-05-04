<?php

namespace App\Services\LiveProduction;

interface LiveProductionSource
{
    /**
     * Returns the current production point for the given timestamp.
     *
     * @return array{kw: float, time: \DateTimeInterface, label: string}
     */
    public function current(\DateTimeInterface $at): array;

    /**
     * Returns the last $count points (sparkline).
     *
     * @return array<int, float>
     */
    public function recent(\DateTimeInterface $at, int $count = 40): array;
}
