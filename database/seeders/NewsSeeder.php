<?php

namespace Database\Seeders;

use App\Models\NewsPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'Recycled Polyester: What GRS Certification Actually Covers',
                'Recycled content claims are only as good as the chain of custody behind them. Here is what the Global Recycled Standard verifies, and what it does not.',
                [
                    'Buyers increasingly ask for recycled polyester by name, but the request often stops at the fibre. GRS certification is a chain-of-custody standard: it tracks recycled input through every processing stage and requires each site in that chain to hold its own certificate.',
                    'That distinction matters. A mill can weave GRS-certified yarn and still be unable to issue a GRS transaction certificate for your order if its dyehouse is not certified. When you specify recycled content, ask for the transaction certificate covering the specific shipment, not the mill\'s scope certificate.',
                    'GRS also carries social and environmental processing criteria — restricted chemistry, wastewater treatment and basic labour provisions. It is a broader standard than a recycled-content claim alone, which is why it takes longer to arrange than a simple substitution.',
                ],
            ],
            [
                'Reading a Fabric Specification: Weight, Width and Why Both Move',
                'Grams per square metre and cuttable width are the two numbers that decide your fabric cost per garment. Neither is as fixed as it looks.',
                [
                    'Fabric is quoted by the metre but consumed by the garment, so the number that actually drives cost is the yield: how many pieces you get from a metre at a given width. A 145cm cloth and a 150cm cloth can differ by a whole panel per lay.',
                    'Weight behaves similarly. Finishing routes — brushing, milling, calendering — all move the final gsm away from the greige figure, sometimes by 10% or more. A specification approved on the greige weight can arrive noticeably lighter or heavier than expected.',
                    'The practical answer is to approve both numbers on the finished hanger rather than the technical sheet, and to state a tolerance in the order. We quote finished weight and cuttable width as standard, with a tolerance of plus or minus 5%.',
                ],
            ],
            [
                'Lead Times Through Chinese New Year: Planning Backwards From Your Delivery Date',
                'Mills close for two to four weeks and restart slowly. Orders placed in December for February delivery are the ones that slip.',
                [
                    'Chinese New Year is the single most predictable disruption in the textile calendar, and also the most frequently underestimated. Mills typically close for two to four weeks, but the more significant effect is the restart: labour returns gradually, and first-pass quality in the opening fortnight needs closer inspection.',
                    'For delivery in the eight weeks after the holiday, we recommend confirming bulk before the end of November. That allows lab dips and hangers to be approved, yarn to be booked, and weaving to be scheduled into the pre-holiday run rather than the recovery period.',
                    'Where a date cannot move, we split the order — part woven before the break, part after — so at least a first delivery lands on time. We publish mill-by-mill closure dates to clients each October.',
                ],
            ],
            [
                'Why We Audit Looms, Not Just Paperwork',
                'A certificate tells you a mill passed an inspection once. Standing in front of the loom tells you whether it can weave your quality next month.',
                [
                    'Supplier documentation is necessary but not sufficient. A quality-management certificate confirms that documented processes exist; it says nothing about whether the mill has the loom type, reed width or finishing capacity your specification actually needs.',
                    'Our audits look at three things a certificate cannot show: the machinery available for your construction, the current order book against your delivery window, and the finishing route the cloth will take after weaving. Most delivery failures we see trace back to the third.',
                    'It also means we can say no earlier. If no mill in our network can hold your specification at your price and date, that is more useful to you in week one than in week nine.',
                ],
            ],
            [
                'Linen After Washing: Setting Shrinkage Expectations Before Bulk',
                'Wet-spun linen moves. Deciding how much, and who absorbs it, belongs in the order — not the complaint email.',
                [
                    'Linen shrinks more than cotton and less predictably, because flax fibre relaxes differently depending on spinning route and finishing. Residual shrinkage of 3-4% after the first wash is normal for a soft-washed linen; unwashed greige can move considerably more.',
                    'The two workable approaches are to pre-shrink at the mill via a sanforising or garment-wash route, or to build the movement into the pattern. Pre-shrinking costs more per metre but removes the variable from your grading.',
                    'Whichever route you choose, agree a tested shrinkage figure with a tolerance and put it in the purchase order. We supply wash-test results with every linen hanger so the number is agreed before bulk rather than discovered after.',
                ],
            ],
            [
                'Digital Print or Rotary Screen: Choosing by Order Size',
                'Digital printing removed the colour limit but not the cost curve. The crossover point is closer to 3,000 metres than most buyers assume.',
                [
                    'Rotary screen printing carries a per-colour screen cost and a minimum that makes short runs uneconomic, but its cost per metre falls sharply with volume. Digital printing has effectively no setup and no colour ceiling, at a higher and flatter per-metre rate.',
                    'For most of the qualities we handle the crossover sits between 2,500 and 3,500 metres per colourway. Below that, digital almost always wins; well above it, screen printing does — and the gap widens with every additional metre.',
                    'Design complexity shifts the line. A photographic or gradient-heavy artwork may be impossible to screen print within a sensible colour count, which makes digital the only route regardless of volume.',
                ],
            ],
        ];

        foreach ($posts as $index => [$title, $excerpt, $paragraphs]) {
            NewsPost::query()->updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title' => $title,
                    'excerpt' => $excerpt,
                    'body' => collect($paragraphs)
                        ->map(fn (string $paragraph): string => "<p>{$paragraph}</p>")
                        ->implode("\n"),
                    'is_published' => true,
                    'published_at' => now()->subWeeks(($index + 1) * 3),
                ]
            );
        }
    }
}
