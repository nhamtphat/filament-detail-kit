<?php

namespace Nhamtphat\FilamentDetailKit\Infolists\Components;

use Closure;
use Filament\Infolists\Components\Entry;

/**
 * A strip of headline figures in a card (the <x-detail::stats> strip).
 *
 * ->stats(fn (Booking $record): array => [
 *     ['label' => 'Ngày chơi', 'value' => $record->date->format('d/m/Y')],
 *     ['label' => 'Còn phải thu', 'value' => '300.000₫', 'tone' => 'primary'],
 * ])
 *
 * tone: null | 'primary' | 'success' | 'danger'. Null items and blank values are dropped.
 */
class StatsEntry extends Entry
{
    protected string $view = 'filament-detail-kit::entries.stats';

    /** @var array<int, array{label: string, value: mixed, tone?: ?string}|null>|Closure */
    protected array|Closure $stats = [];

    /**
     * @param  array<int, array{label: string, value: mixed, tone?: ?string}|null>|Closure  $stats
     */
    public function stats(array|Closure $stats): static
    {
        $this->stats = $stats;

        return $this;
    }

    /**
     * @return list<array{label: string, value: mixed, tone?: ?string}>
     */
    public function getStats(): array
    {
        return collect($this->evaluate($this->stats))
            ->filter(fn (?array $stat): bool => filled($stat['value'] ?? null))
            ->values()
            ->all();
    }
}
