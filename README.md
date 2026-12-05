# filament-detail-kit

Detail-page building blocks for Filament 5, taken from the booking page of khongloithoat / kichbansat:
a summary with an action bar pinned to the bottom on phones, a stat strip, cards, notes, a ledger that ends
in a closing balance, an activity timeline and bottom-sheet modals.

Two ways in, one look:

- **Blade components** (`<x-detail::…>`) for custom pages and Livewire components.
- **Infolist entries** (`StatsEntry`, `LedgerEntry`, `TimelineEntry`, `CalloutEntry`) for resource view pages.
  They render through the same Blade components. For a plain card of fields use Filament's own `Section`.

## Install

```bash
composer require nhamtphat/filament-detail-kit
```

In the panel theme (`resources/css/filament/<panel>/theme.css`), then `npm run build`:

```css
@import '../../../vendor/nhamtphat/filament-detail-kit/resources/css/detail-kit.css';
@source '../../../vendor/nhamtphat/filament-detail-kit/resources/views';
```

## Blade components

```blade
<x-detail::page sticky-actions>
    <x-detail::summary eyebrow="#{{ $booking->id }} · {{ $branch }}" :heading="$room" :badge="$statusLabel" :badge-color="$statusColor" sticky fill>
        <x-slot:actions>
            <div>{{ $this->couponAction }}</div>
            <div>{{ $this->payAction }}</div>
            <div class="shrink-0">{{ $this->moreActions }}</div>
        </x-slot:actions>
        <x-detail::stats>
            <x-detail::stat label="Ngày chơi">T6, 05/12/2026</x-detail::stat>
            <x-detail::stat label="Còn phải thu" tone="primary">300.000₫</x-detail::stat>
        </x-detail::stats>
    </x-detail::summary>

    <x-detail::callout label="Ghi chú nội bộ" :tone="filled($note) ? 'danger' : null">
        {{ $note }}
        <x-slot:actions>{{ $this->editNoteAction }}</x-slot:actions>
    </x-detail::callout>

    <x-detail::columns>
        <x-slot:main>
            <x-detail::card heading="Thanh toán" icon="heroicon-o-banknotes">
                <x-slot:actions>{{ $this->surchargeAction }}</x-slot:actions>
                <x-detail::ledger>
                    <x-detail::ledger.row label="Vé 4 người" hint="HSSV ×2" amount="600.000₫" />
                    <x-detail::ledger.row label="Tổng" amount="600.000₫" total />
                    <x-detail::ledger.group label="Đã thu" hint="1 giao dịch" amount="− 300.000₫" :open="$hasPending">
                        <x-detail::ledger.sub-row wire:click="..." amount="300.000₫" status="Đã nhận" tone="success">Chuyển khoản · #12</x-detail::ledger.sub-row>
                    </x-detail::ledger.group>
                </x-detail::ledger>
                <x-detail::ledger.footer label="Còn phải thu">300.000₫</x-detail::ledger.footer>
            </x-detail::card>
        </x-slot:main>
        <x-slot:aside>
            <x-detail::card heading="Khách hàng" icon="heroicon-o-user">
                <x-detail::fields>
                    <x-detail::field label="Họ tên" class="font-semibold">{{ $name }}</x-detail::field>
                    <x-detail::field label="Email">{{ $email }}</x-detail::field>
                </x-detail::fields>
            </x-detail::card>
            <x-detail::card heading="Hoạt động" icon="heroicon-o-clock" collapsible>
                <x-detail::timeline>
                    <x-detail::timeline.item meta="An · 05/12 10:00" tone="success">Thu 300.000₫</x-detail::timeline.item>
                </x-detail::timeline>
            </x-detail::card>
        </x-slot:aside>
    </x-detail::columns>
</x-detail::page>
```

| Component | Props |
|---|---|
| `page` | `sticky-actions` (room for the pinned bar on phones) |
| `summary` | `eyebrow`, `heading`, `badge`, `badge-color`, `sticky` (bar pinned to the bottom on phones; wrap an action in `.shrink-0` to keep its size), `fill` (all actions but the last share the width); slot `actions`; default slot under a divider |
| `stats` / `stat` | `label`, `tone` (`primary` \| `success` \| `danger`: the headline figure) |
| `callout` | `label`, `tone` (`danger`: tinted, bold), `meta` (muted line under the text); slot `actions`; empty → `—` |
| `card` | `heading`, `icon`, `collapsible`, `collapse-label`; slot `actions` |
| `fields` / `field` | `label`; empty → `—` |
| `ledger` / `ledger.row` | `label`, `hint`, `amount`, `total` |
| `ledger.group` | `label`, `hint`, `amount`, `open`; slot = `ledger.sub-row`s (folds only if there are any) |
| `ledger.sub-row` | `amount`, `status`, `tone`; other attributes go on the button (`wire:click`, `wire:key`) |
| `ledger.footer` | `label`, `tone` (`primary` \| `success` \| `danger` \| `gray`) |
| `timeline` / `timeline.item` | `meta`, `tone` (`success` \| `primary` \| `danger` \| `warning` \| `gray`) |
| `columns` | slots `main` (3/5) and `aside` (2/5) from `lg` |

Bottom sheet on phones for any action modal:

```php
->extraModalWindowAttributes(['class' => 'fi-detail-sheet'], merge: true)
```

## Infolist entries

```php
use Nhamtphat\FilamentDetailKit\Infolists\Components\{CalloutEntry, LedgerEntry, StatsEntry, TimelineEntry};

StatsEntry::make('summary')->stats(fn (Booking $record): array => [
    ['label' => 'Ngày', 'value' => $record->date->format('d/m/Y')],
    ['label' => 'Còn phải thu', 'value' => Str::money($record->remaining), 'tone' => 'primary'],
]),
CalloutEntry::make('internal_note')->label('Ghi chú nội bộ')
    ->tone(fn (?string $state): ?string => filled($state) ? 'danger' : null)
    ->caption(fn (Booking $record): ?string => $record->noted_at?->format('H:i d/m')),
LedgerEntry::make('payment')->label('Thanh toán')->icon('heroicon-o-banknotes')
    ->rows(fn (Booking $record): array => [
        ['label' => 'Tiền phòng', 'amount' => Str::money($record->subtotal)],
        $record->surcharge ? ['label' => 'Phụ thu', 'amount' => Str::money($record->surcharge)] : null,
        ['label' => 'Tổng', 'amount' => Str::money($record->total), 'total' => true],
    ])
    ->footer(fn (Booking $record): array => ['label' => 'Còn phải thu', 'value' => Str::money($record->remaining)]),
TimelineEntry::make('activity')->label('Hoạt động')->icon('heroicon-o-clock')
    ->items(fn (Booking $record): array => $record->histories->map(fn ($history): array => [
        'text' => $history->content,
        'meta' => $history->created_at->format('d/m H:i'),
    ])->all()),
```

Null rows / items and blank stat values are dropped, so conditional lines are `$cond ? [...] : null`.
Each entry draws its own card: put them in a `Grid`, not inside a `Section`.

## Gotchas

- Filament injects every public method of an entry into its view as a Blade variable (`$stats`, `$getStats`, ...):
  locals in custom entry views must not share those names.
- Filament's `Component` already uses `$meta` / `meta()`, which is why `CalloutEntry` calls its muted line `caption()`.
- The theme must `@source` the package views, or the Tailwind classes they use are missing.
