<?php
namespace App\Support;
use App\Models\{Alert, Announcement, Asset};

/** Items for the advertisement-style bar above the navigation. Personal alerts are shown only to the logged-in owner. */
class Ticker
{
    public static function items(): array
    {
        $items = Announcement::where('is_active', true)->latest()->limit(5)->get()->map(fn($a) => ['text' => '📢 ' . $a->message, 'link' => $a->link])->all();
        $u = auth()->user();
        if ($u && $u->role === 'purchaser') {
            foreach (Alert::with('asset')->where('customer_id', $u->id)->where('status', '!=', 'Resolved')->latest()->limit(3)->get() as $a)
                $items[] = ['text' => "⚠ Your valve {$a->asset->code}: {$a->type} ({$a->severity}) — maintenance action needed", 'link' => route('account.valves')];
            foreach (Asset::where('customer_id', $u->id)->whereNotNull('next_maintenance')->whereDate('next_maintenance', '<=', now()->addDays(config('jetflo.reminder_days')))->limit(3)->get() as $a)
                $items[] = ['text' => "🛠 Valve {$a->code} maintenance due " . $a->next_maintenance->format('d M Y'), 'link' => route('account.valves')];
        }
        return $items;
    }
}
