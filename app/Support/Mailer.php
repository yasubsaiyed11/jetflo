<?php
namespace App\Support;
use Illuminate\Support\Facades\{Log, Mail};

/** Single place for all outgoing email. Failures are logged and never break the page. */
class Mailer
{
    public static function send($to, string $subject, string $body, $cc = null): bool
    {
        $to = array_values(array_unique(array_filter((array) $to)));
        if (!$to) return false;
        try {
            Mail::raw($body, function ($m) use ($to, $subject, $cc) { $m->to($to)->subject($subject); if ($cc) $m->cc($cc); });
            return true;
        } catch (\Throwable $e) { Log::error('Mail failed: ' . $e->getMessage()); return false; }
    }
}
