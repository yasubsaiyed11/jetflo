<?php
namespace App\Support;
use App\Models\{Alert, Maintenance};

class Notifier
{
    /** Emails an alert/maintenance record to: the entered address, the valve's customer, and the assigned engineer. */
    public static function record(string $kind, $rec, ?string $cc = null): bool
    {
        $rec->loadMissing('asset.customer');
        $a = $rec->asset; $tech = $rec->assigned_to ? \App\Models\User::find($rec->assigned_to) : null;
        $body = "$kind for valve {$a->code} ({$a->name})\nLocation: {$a->location}\nCompany: " . ($a->customer->company ?? $a->customer->name ?? '—') . "\nType: {$rec->type}\n"
            . ($rec instanceof Alert ? "Severity: {$rec->severity}\n" : 'Scheduled: ' . (optional($rec->scheduled_on)->format('d M Y') ?: 'TBD') . "\n")
            . "\n" . ($rec instanceof Alert ? $rec->message : $rec->description) . "\n\nPlease log in to review: " . route('login');
        return Mailer::send([$rec->email_to, $a->customer->email ?? null, $tech->email ?? null], "[" . config('jetflo.name') . "] $kind: {$a->code} – {$rec->type}", $body, $cc);
    }
}
