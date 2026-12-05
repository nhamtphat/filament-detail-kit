<?php

namespace Nhamtphat\FilamentDetailKit\Infolists\Components;

use Closure;
use Filament\Infolists\Components\Entry;
use Filament\Support\Concerns\HasIcon;

/**
 * A card of money (or count) lines ending in a closing balance: the entry's label is the card heading.
 *
 * ->rows(fn (Booking $record): array => [
 *     ['label' => 'Vé 4 người', 'hint' => 'HSSV ×2', 'amount' => '600.000₫'],
 *     $record->surcharge ? ['label' => 'Phụ thu', 'amount' => '50.000₫'] : null,
 *     ['label' => 'Tổng', 'amount' => '650.000₫', 'total' => true],
 * ])
 * ->footer(['label' => 'Còn phải thu', 'value' => '350.000₫', 'tone' => 'primary'])
 *
 * Null rows are dropped; footer tone: 'primary' (tinted) | 'success' | 'danger'.
 */
class LedgerEntry extends Entry
{
    use HasIcon;

    protected string $view = 'filament-detail-kit::entries.ledger';

    /** @var array<int, array{label: string, hint?: ?string, amount?: mixed, total?: bool}|null>|Closure */
    protected array|Closure $rows = [];

    /** @var array{label: string, value: mixed, tone?: string}|Closure|null */
    protected array|Closure|null $footer = null;

    /**
     * @param  array<int, array{label: string, hint?: ?string, amount?: mixed, total?: bool}|null>|Closure  $rows
     */
    public function rows(array|Closure $rows): static
    {
        $this->rows = $rows;

        return $this;
    }

    /**
     * @param  array{label: string, value: mixed, tone?: string}|Closure|null  $footer
     */
    public function footer(array|Closure|null $footer): static
    {
        $this->footer = $footer;

        return $this;
    }

    /**
     * @return list<array{label: string, hint?: ?string, amount?: mixed, total?: bool}>
     */
    public function getRows(): array
    {
        return array_values(array_filter($this->evaluate($this->rows) ?? []));
    }

    /**
     * @return array{label: string, value: mixed, tone?: string}|null
     */
    public function getFooter(): ?array
    {
        return $this->evaluate($this->footer) ?: null;
    }
}
