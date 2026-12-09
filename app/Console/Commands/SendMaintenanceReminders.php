<?php
namespace App\Console\Commands;
use App\Models\{Alert, Asset};
use App\Support\Mailer;
use Illuminate\Console\Command;

class SendMaintenanceReminders extends Command
{
    protected $signature = 'jetflo:reminders';
    protected $description = 'Email each customer about valves whose maintenance is due soon or overdue (and raise an alert they can see).';

    public function handle(): int
    {
        $days = config('jetflo.reminder_days');
        $due = Asset::with('customer')->whereNotNull('customer_id')->whereNotNull('next_maintenance')
            ->whereDate('next_maintenance', '<=', now()->addDays($days))
            ->where(fn($q) => $q->whereNull('last_reminded_at')->orWhere('last_reminded_at', '<=', now()->subDays(7)))->get()->groupBy('customer_id');
        $sent = 0;
        foreach ($due as $assets) {
            $c = $assets->first()->customer;
            if (!$c || !$c->is_active) continue;
            $body = "Dear " . ($c->company ?: $c->name) . ",\n\nThe following valves are due for maintenance:\n\n";
            foreach ($assets as $a) {
                $body .= "- {$a->code} {$a->name} ({$a->location}) — due " . $a->next_maintenance->format('d M Y') . ($a->next_maintenance->isPast() ? ' (OVERDUE)' : '') . "\n";
                if (!Alert::where('asset_id', $a->id)->where('type', 'Maintenance due')->where('status', '!=', 'Resolved')->exists())
                    Alert::create(['asset_id' => $a->id, 'customer_id' => $c->id, 'type' => 'Maintenance due', 'severity' => $a->next_maintenance->isPast() ? 'High' : 'Medium',
                        'message' => 'Scheduled maintenance is due on ' . $a->next_maintenance->format('d M Y') . '.']);
                $a->update(['last_reminded_at' => now()]);
            }
            $body .= "\nPlease log in to request service: " . route('account.valves') . "\n\n" . config('jetflo.name') . "\n" . config('jetflo.phone');
            Mailer::send($c->email, 'Valve maintenance reminder', $body, config('jetflo.email')) && $sent++;
        }
        $this->info("Reminder emails sent to $sent customer(s).");
        return self::SUCCESS;
    }
}
