<?php

namespace Nhamtphat\FilamentDetailKit\Infolists\Components;

use Closure;
use Filament\Infolists\Components\Entry;
use Filament\Support\Concerns\HasIcon;

/**
 * An activity card, one dot per event: the entry's label is the card heading. Hidden when there is no event.
 *
 * ->items(fn (Booking $record): array => $record->histories->map(fn ($history): array => [
 *     'text' => $history->content,
 *     'meta' => $history->user?->name.' · '.$history->created_at->format('d/m H:i'),
 *     'tone' => 'success', // success | primary | danger | warning | gray
 * ])->all())
 */
class TimelineEntry extends Entry
{
    use HasIcon;

    protected string $view = 'filament-detail-kit::entries.timeline';

    /** @var array<int, array{text: string, meta?: ?string, tone?: ?string}>|Closure */
    protected array|Closure $items = [];

    protected bool|Closure $isCollapsible = true;

    /**
     * @param  array<int, array{text: string, meta?: ?string, tone?: ?string}>|Closure  $items
     */
    public function items(array|Closure $items): static
    {
        $this->items = $items;

        return $this;
    }

    public function collapsible(bool|Closure $condition = true): static
    {
        $this->isCollapsible = $condition;

        return $this;
    }

    /**
     * @return list<array{text: string, meta?: ?string, tone?: ?string}>
     */
    public function getItems(): array
    {
        return array_values(collect($this->evaluate($this->items))->all());
    }

    public function isCollapsible(): bool
    {
        return (bool) $this->evaluate($this->isCollapsible);
    }
}
