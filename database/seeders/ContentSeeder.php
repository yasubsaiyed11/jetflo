<?php
namespace Database\Seeders;
use App\Models\{Announcement, Certificate, Partner, Slide};
use Illuminate\Database\Seeder;

/** Website content. Safe to run repeatedly. Replace slide images / upload certificate PDFs / client logos from the admin panel. */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Engineered for Flow. Built for Reliability.', 'Industrial valves for oil & gas, water treatment, chemical processing and power generation.'], ['Ball, Gate, Globe, Check & Butterfly Valves', 'Browse the catalogue and order online.'],
                  ['Maintenance you never miss', 'Automatic reminders and alerts for every valve we supply.'], ['Custom quotations', 'Tell us your requirement and we will respond with pricing.']] as $i => [$t, $s])
            Slide::updateOrCreate(['sort_order' => $i], ['title' => $t, 'subtitle' => $s, 'image_url' => 'https://picsum.photos/seed/jetflo-slide-' . ($i + 1) . '/1600/700', 'is_active' => true]); // PLACEHOLDER images — replace in Admin → Home slides
        Announcement::firstOrCreate(['message' => 'Welcome to Jetflo Engineers! Register to order online, track your valves and receive maintenance reminders.'], ['is_active' => true]);

        Certificate::where('title', 'like', '%(sample%')->delete();
        foreach (['Fire Safe Certificate', 'NSIC Certificate', 'Type Test Certificate', 'ZED Certificate'] as $t)
            Certificate::firstOrCreate(['title' => $t], ['issued_by' => 'Jetflo Engineers', 'description' => 'Upload the PDF in Admin → Certificates so visitors can view it here.']);

        // Client logos shown on the company website (hosted by the company's web provider — download and re-host for reliability).
        foreach ([25 => 'png', 26 => 'webp', 31 => 'png', 32 => 'png', 33 => 'png', 34 => 'png', 35 => 'png', 36 => 'png', 37 => 'png', 38 => 'png', 39 => 'png', 40 => 'png', 41 => 'png'] as $n => $ext)
            Partner::firstOrCreate(['logo_url' => "https://console.spideraiweb.com/img/Jetflo%20Engineers/clients/$n.$ext"], ['name' => "Client $n", 'sort_order' => $n, 'is_active' => true]);
    }
}
