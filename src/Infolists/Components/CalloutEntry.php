<?php

namespace Nhamtphat\FilamentDetailKit\Infolists\Components;

use Closure;
use Filament\Infolists\Components\Entry;

/**
 * A labelled note box; the entry's state is the text, blank → muted "—".
 *
 * CalloutEntry::make('internal_note')->label('Ghi chú nội bộ')
 *     ->tone(fn (?string $state): ?string => filled($state) ? 'danger' : null)
 *     ->caption(fn (Booking $record): string => $record->noteBy->name.' · '.$record->noted_at->format('H:i d/m'))
 */
class CalloutEntry extends Entry
{
    protected string $view = 'filament-detail-kit::entries.callout';

    protected string|Closure|null $tone = null;

    protected string|Closure|null $caption = null;

    public function tone(string|Closure|null $tone): static
    {
        $this->tone = $tone;

        return $this;
    }

    public function caption(string|Closure|null $caption): static
    {
        $this->caption = $caption;

        return $this;
    }

    public function getCaption(): ?string
    {
        return $this->evaluate($this->caption);
    }

    public function getTone(): ?string
    {
        return $this->evaluate($this->tone);
    }
}
