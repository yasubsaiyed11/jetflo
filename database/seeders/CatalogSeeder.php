<?php
namespace Database\Seeders;
use App\Models\{Category, Product, ProductImage};
use Illuminate\Database\Seeder;

/** Jetflo Engineers' real product categories and three featured valves. Safe to run repeatedly. Prices are SAMPLE values — set real ones in Admin → Products. */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Gate Valves', 'Knife Edge Gate Valves', 'Globe Valves', 'Non Return Check Valves', 'Check Valves (Single & Dual Plate)', 'Strainers', 'Butterfly Valves', 'Ball Valves', 'Plug & Piston Valves', 'Diaphragm Valves'];
        $cat = [];
        foreach ($names as $n) $cat[$n] = Category::updateOrCreate(['slug' => str($n)->slug()], ['name' => $n]);

        // Remove the earlier picsum demo products (they are replaced by the real range below)
        Product::where('image_url', 'like', '%picsum.photos%')->get()->each(fn($p) => $p->delete());
        Category::whereDoesntHave('products')->whereNotIn('slug', $cat ? collect($cat)->pluck('slug')->all() : [])->delete();

        // usage/install text is plain-language for buyers with no valve background; gst_rate is illustrative (edit per real HSN classification in Admin → Products)
        $items = [
            ['Ball Valves', 'Ball Valve', 'ball-valve', 3500, '/images/products/ball.jpg',
             'Quarter-turn shut-off valve with a bored ball that gives tight, reliable sealing and quick operation. Available in floating-ball and trunnion-mounted designs, in one-, two- and three-piece bodies with blow-out proof stem and full or reduced port, plus 3-way and 4-way versions. Suited to oil & gas, water treatment, chemical processing and power plants.',
             'Cast iron, carbon steel, cast steel, stainless steel 304 / 316 / 316L (CF8 / CF8M)', '1 piece, 2 piece, 3 piece; full or reduced port; 3-way / 4-way', 'ASA 125 / 150 / 300 class', 'Screwed (S-E), socket weld (S-W), flanged (F-E)', 'Oil & gas, water treatment, chemical processing, power generation',
             "A ball valve is a simple on/off tap for a pipeline — turn the handle a quarter turn and the flow is either fully open or fully shut. It gives a tight seal, so it's a good choice wherever you need to completely stop flow quickly, such as before a pump, a tank, or a section of pipe that needs isolating for maintenance.",
             'It is fitted directly into a straight run of pipe (horizontal or vertical), usually at isolation points — near pumps, tanks, meters, or at the start/end of a pipeline section — so that part of the system can be shut off without affecting the rest.',
             18.00],
            ['Gate Valves', 'Gate Valve', 'gate-valve', 6500, '/images/products/gate.jpg',
             'Straight-through isolation valve for on/off service with minimal pressure drop when fully open. Outside screw and yoke (OS&Y) type with bolted bonnet in cast steel, cast iron and stainless steel, plus forged steel gate valves for high-pressure lines. Built for water, process and power applications.',
             'Cast steel, cast iron, cast stainless steel, forged carbon steel', 'Outside screw & yoke, bolted bonnet; forged screwed / SW / BW', 'ASA 125 to 1500 class; forged 800 / 1500 / 2500 class', 'Flanged; screwed, socket weld or butt weld (forged)', 'Water & irrigation, process industries, power, oil & chemical',
             'A gate valve works like a sliding gate inside the pipe: turning the handwheel raises or lowers a metal gate to open or close the flow path. It is meant to be left either fully open or fully closed (not used for throttling), and when open it lets liquid pass through with very little resistance.',
             'It is installed in-line on larger pipes carrying water, steam or process fluids — typically at the main shut-off points of a plant or pipeline, such as the main supply line, a tank outlet, or a section that is isolated only occasionally for maintenance.',
             12.00],
            ['Butterfly Valves', 'Butterfly Valve', 'butterfly-valve', 4800, '/images/products/butterfly.jpg',
             'Compact quarter-turn valve with a rotating disc, light in weight and economical for large pipe sizes. Offered in centric-disc designs with moulded or replaceable nitrile seats and epoxy-resin coating, as well as offset-disc and high-performance (spherical disc) versions, PTFE / PFA / FEP lined and damper types.',
             'Cast iron, cast carbon steel, investment-cast CF8 / CF8M, fabricated', 'Centric disc, offset disc, high-performance spherical disc, wafer / double flange', 'Up to ASA 150 / 300 class (high-performance)', 'Wafer, lug, double flanged', 'Water & wastewater, HVAC, chemical, process industries',
             "A butterfly valve uses a rotating disc, like a flap, to control flow with a simple quarter-turn of the handle. It's lighter and more compact than a gate valve, which makes it a cost-effective choice for large-diameter pipes, and it can also be used to partially open for throttling, not just on/off.",
             'It is clamped between two pipe flanges (wafer type) or bolted on one side (lug type), commonly at the inlet/outlet of large water lines, HVAC ducts, or tanks where space is limited and the pipe diameter is large.',
             18.00],
        ];
        foreach ($items as [$c, $name, $slug, $price, $img, $desc, $mat, $size, $pr, $conn, $app, $usage, $install, $gstRate]) {
            $p = Product::updateOrCreate(['slug' => $slug], ['category_id' => $cat[$c]->id, 'name' => $name, 'price' => $price, 'image_url' => $img, 'description' => $desc,
                'material' => $mat, 'size_range' => $size, 'pressure_rating' => $pr, 'connection_type' => $conn, 'applications' => $app, 'is_published' => true,
                'usage_text' => $usage, 'install_text' => $install, 'install_image_url' => $img, 'gst_rate' => $gstRate]);
            ProductImage::updateOrCreate(['product_id' => $p->id, 'url' => $img]);
        }
    }
}
