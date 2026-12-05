<?php

namespace Nhamtphat\FilamentDetailKit\Tests;

class BladeComponentsTest extends TestCase
{
    public function test_summary_renders_heading_badge_actions_and_stats(): void
    {
        $this->blade(<<<'BLADE'
            <x-detail::summary eyebrow="#7 · Q1" heading="Phòng A" badge="Đã cọc" badge-color="success" sticky fill>
                <x-slot:actions><button>Thu</button></x-slot:actions>
                <x-detail::stats>
                    <x-detail::stat label="Giờ">13:00</x-detail::stat>
                    <x-detail::stat label="Còn phải thu" tone="primary">300.000₫</x-detail::stat>
                </x-detail::stats>
            </x-detail::summary>
            BLADE)
            ->assertSee(['#7 · Q1', 'Phòng A', 'Đã cọc', 'Thu', 'Giờ', '13:00', 'Còn phải thu'])
            ->assertSee('max-md:fixed', false)
            ->assertSee('max-md:[&>*:not(:last-child)]:flex-auto', false)
            ->assertSee('text-primary-600', false);
    }

    public function test_summary_without_actions_or_stats_renders_neither_bar_nor_divider(): void
    {
        $this->blade('<x-detail::summary heading="Phòng A" sticky />')
            ->assertDontSee('max-md:fixed', false)
            ->assertDontSee('border-t', false);
    }

    public function test_empty_callout_and_field_show_a_dash(): void
    {
        $this->blade('<x-detail::callout label="Ghi chú" tone="danger"></x-detail::callout>')
            ->assertSee('—')
            ->assertDontSee('font-semibold text-danger-600', false);

        $this->blade('<x-detail::callout label="Ghi chú" tone="danger">Khách tới trễ</x-detail::callout>')
            ->assertSee('Khách tới trễ')
            ->assertSee('bg-danger-50', false);

        $this->blade('<x-detail::fields><x-detail::field label="Email">  </x-detail::field></x-detail::fields>')
            ->assertSee('—');
    }

    public function test_ledger_group_folds_only_when_it_has_sub_rows(): void
    {
        $this->blade('<x-detail::ledger><x-detail::ledger.group label="Đã thu" hint="1 giao dịch" amount="0₫" /></x-detail::ledger>')
            ->assertDontSee('x-on:click', false)
            ->assertDontSee('1 giao dịch');

        $this->blade(<<<'BLADE'
            <x-detail::ledger>
                <x-detail::ledger.row label="Vé" hint="HSSV ×2" amount="600.000₫" />
                <x-detail::ledger.row label="Tổng" amount="600.000₫" total />
                <x-detail::ledger.group label="Đã thu" hint="1 giao dịch" amount="− 300.000₫" open>
                    <x-detail::ledger.sub-row wire:click="view(1)" amount="300.000₫" status="Đã nhận" tone="success">Chuyển khoản · #1</x-detail::ledger.sub-row>
                </x-detail::ledger.group>
            </x-detail::ledger>
            <x-detail::ledger.footer label="Còn phải thu">300.000₫</x-detail::ledger.footer>
            BLADE)
            ->assertSee(['HSSV ×2', '1 giao dịch', 'Chuyển khoản · #1', 'Đã nhận', 'Còn phải thu'])
            ->assertSee('wire:click="view(1)"', false)
            ->assertSee('{ open: true }', false)
            ->assertSee('bg-primary-50', false);
    }

    public function test_card_header_and_collapsible_timeline(): void
    {
        $this->blade(<<<'BLADE'
            <x-detail::card heading="Hoạt động" icon="heroicon-o-clock" collapsible>
                <x-detail::timeline>
                    <x-detail::timeline.item meta="An · 01/12 10:00" tone="success">Thu 300.000₫</x-detail::timeline.item>
                </x-detail::timeline>
            </x-detail::card>
            BLADE)
            ->assertSee(['Hoạt động', 'Thu 300.000₫', 'An · 01/12 10:00'])
            ->assertSee('x-show="open"', false)
            ->assertSee('bg-success-500', false);

        $this->blade('<x-detail::card>body</x-detail::card>')->assertDontSee('<header', false);
    }

    public function test_callout_meta_and_gray_footer(): void
    {
        $this->blade('<x-detail::callout label="Lý do huỷ" tone="danger" meta="Khách · 10:00 05/12">Đổi ý</x-detail::callout>')
            ->assertSee(['Đổi ý', 'Khách · 10:00 05/12']);

        $this->blade('<x-detail::ledger.footer label="Đã huỷ" tone="gray">—</x-detail::ledger.footer>')
            ->assertSee('text-gray-500', false)
            ->assertDontSee('bg-primary-50', false);
    }
}
