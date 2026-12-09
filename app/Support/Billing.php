<?php
namespace App\Support;

/** Simple price <-> GST helper. gst_rate is stored per product (Admin → Products); 18% is the default used in the seed data as an illustrative figure — always confirm the correct HSN/GST rate before issuing a real invoice. */
class Billing
{
    public static function breakdown(float $price, float $gstRate, int $qty = 1): array
    {
        $base = round($price * $qty, 2);
        $gst = round($base * $gstRate / 100, 2);
        return ['qty' => $qty, 'unit' => $price, 'rate' => $gstRate, 'base' => $base, 'gst' => $gst, 'total' => $base + $gst];
    }

    public static function emailBody(array $p, string $slug, ?string $gstNumber): string
    {
        $b = self::breakdown($p['price'], $p['gst_rate']);
        $lines = "{$p['name']} ({$p['cat']})\n\n{$p['desc']}\n\n"
            . "Specifications\nMaterial: {$p['material']}\nSize range: {$p['size_range']}\nPressure rating: {$p['pressure_rating']}\nConnection: {$p['connection_type']}\nApplications: {$p['applications']}\n\n";
        if ($p['usage']) $lines .= "What it's used for\n{$p['usage']}\n\n";
        if ($p['install']) $lines .= "Where / how it's installed\n{$p['install']}\n\n";
        $lines .= $gstNumber ? "TAX INVOICE (estimate)\nGSTIN: {$gstNumber}\n" : "PRICE (estimate)\n";
        $lines .= sprintf("Price excl. GST: Rs %s\nGST (%s%%): Rs %s\nPrice incl. GST: Rs %s\n\n", number_format($b['base']), rtrim(rtrim(number_format($b['rate'], 2), '0'), '.'), number_format($b['gst']), number_format($b['total']));
        $lines .= "This is an estimate for one unit; final pricing and invoice are confirmed at the time of order.\n\n";
        $lines .= 'View online: ' . route('products.show', $slug) . "\n\n" . config('jetflo.name') . ' | ' . config('jetflo.phone') . ' | ' . config('jetflo.email');
        return $lines;
    }
}
