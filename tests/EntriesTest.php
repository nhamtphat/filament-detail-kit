<?php

namespace Nhamtphat\FilamentDetailKit\Tests;

use Nhamtphat\FilamentDetailKit\Infolists\Components\CalloutEntry;
use Nhamtphat\FilamentDetailKit\Infolists\Components\LedgerEntry;
use Nhamtphat\FilamentDetailKit\Infolists\Components\StatsEntry;
use Nhamtphat\FilamentDetailKit\Infolists\Components\TimelineEntry;

class EntriesTest extends TestCase
{
    public function test_stats_drop_null_items_and_blank_values(): void
    {
        $entry = StatsEntry::make('summary')->stats(fn (): array => [
            ['label' => 'Giờ', 'value' => '13:00'],
            null,
            ['label' => 'Ghi chú', 'value' => ''],
        ]);

        $this->assertSame([['label' => 'Giờ', 'value' => '13:00']], $entry->getStats());
    }

    public function test_ledger_drops_null_rows_and_keeps_the_footer(): void
    {
        $entry = LedgerEntry::make('payment')
            ->rows([['label' => 'Vé', 'amount' => '1₫'], null, ['label' => 'Tổng', 'amount' => '1₫', 'total' => true]])
            ->footer(fn (): array => ['label' => 'Còn phải thu', 'value' => '1₫']);

        $this->assertSame(['Vé', 'Tổng'], array_column($entry->getRows(), 'label'));
        $this->assertSame('Còn phải thu', $entry->getFooter()['label']);
        $this->assertNull(LedgerEntry::make('payment')->getFooter());
    }

    public function test_timeline_items_from_a_collection(): void
    {
        $entry = TimelineEntry::make('activity')->items(fn () => collect([['text' => 'Tạo booking']]));

        $this->assertSame([['text' => 'Tạo booking']], $entry->getItems());
        $this->assertTrue($entry->isCollapsible());
    }

    public function test_callout_tone_and_caption(): void
    {
        $entry = CalloutEntry::make('reason')->tone('danger')->caption(fn (): string => 'An · 10:00');

        $this->assertSame('danger', $entry->getTone());
        $this->assertSame('An · 10:00', $entry->getCaption());
        $this->assertNull(CalloutEntry::make('reason')->getCaption());
    }
}
