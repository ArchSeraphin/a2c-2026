<?php

namespace App\Services\LiveProduction;

use Illuminate\Support\Facades\Cache;

class ProfileBasedSource implements LiveProductionSource
{
    public function __construct(private readonly string $profilePath)
    {
    }

    public function current(\DateTimeInterface $at): array
    {
        $profile = $this->loadProfile();
        $index = $this->indexFor($at);

        return [
            'kw' => (float) $profile['points'][$index],
            'time' => $at,
            'label' => $profile['label'],
        ];
    }

    public function recent(\DateTimeInterface $at, int $count = 40): array
    {
        $profile = $this->loadProfile();
        $end = $this->indexFor($at);
        $points = [];

        for ($i = $count - 1; $i >= 0; $i--) {
            $idx = ($end - $i + count($profile['points'])) % count($profile['points']);
            $points[] = (float) $profile['points'][$idx];
        }

        return $points;
    }

    private function indexFor(\DateTimeInterface $at): int
    {
        $minutes = ((int) $at->format('H')) * 60 + (int) $at->format('i');
        return intdiv($minutes, 5);
    }

    private function loadProfile(): array
    {
        return Cache::remember(
            'live_production:profile:' . md5($this->profilePath),
            now()->addHour(),
            fn () => json_decode(file_get_contents($this->profilePath), true, 512, JSON_THROW_ON_ERROR)
        );
    }
}
