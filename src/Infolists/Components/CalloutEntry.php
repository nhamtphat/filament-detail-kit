<?php

namespace Nhamtphat\FilamentDetailKit\Infolists\Components;

use Closure;
use Filament\Infolists\Components\Entry;

/**
 * A labelled note box; the entry's state is the text, blank → muted "—".
 *
 * CalloutEntry::make('internal_note')->label('Ghi chú nội bộ')
 *     ->tone(fn (?string $state): ?string => filled($state) ? 'danger' : null)
 */
class CalloutEntry extends Entry
{
    protected string $view = 'filament-detail-kit::entries.callout';

    protected string|Closure|null $tone = null;

    public function tone(string|Closure|null $tone): static
    {
        $this->tone = $tone;

        return $this;
    }

    public function getTone(): ?string
    {
        return $this->evaluate($this->tone);
    }
}
