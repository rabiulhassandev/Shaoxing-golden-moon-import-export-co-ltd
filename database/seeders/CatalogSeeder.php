<?php

namespace Database\Seeders;

use App\Enums\WeightClass;
use App\Models\Category;
use App\Models\Fabric;
use App\Models\Pattern;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    /**
     * Demo catalog. The single `categories` table serves both the catalog
     * filters and the inquiry form's "Fabric Interest" list, reconciling the
     * two conflicting taxonomies in the source design.
     */
    public function run(): void
    {
        $this->publishDemoImages();

        $categories = $this->seedCategories();
        $patterns = $this->seedPatterns();

        $swatch = 0;

        foreach ($this->fabrics() as $index => $data) {
            $swatch++;

            $fabric = Fabric::query()->updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'name' => $data['name'],
                    'category_id' => $categories[$data['category']]->id,
                    'pattern_id' => $patterns[$data['pattern']]->id,
                    'weight_class' => $this->weightClassFor($data['gsm']),
                    'composition' => $data['composition'],
                    'weight_gsm' => $data['gsm'],
                    'width_cm' => $data['width'],
                    'moq_meters' => $data['moq'],
                    'lead_time_min_days' => $data['lead'][0],
                    'lead_time_max_days' => $data['lead'][1],
                    'short_description' => $data['short'],
                    'description' => $data['description'],
                    'is_featured' => $data['featured'] ?? false,
                    'is_active' => true,
                    'sort_order' => $index,
                ]
            );

            $this->attachImages($fabric, $swatch);
        }
    }

    /**
     * Copies the repo-tracked demo swatches onto the public disk so a fresh
     * clone seeds with working imagery. Real photography replaces these via
     * the admin uploader.
     */
    private function publishDemoImages(): void
    {
        $source = database_path('seeders/assets/fabrics');

        if (! is_dir($source)) {
            return;
        }

        $disk = Storage::disk('public');

        foreach (File::files($source) as $file) {
            $target = 'fabrics/'.$file->getFilename();

            if (! $disk->exists($target)) {
                $disk->put($target, $file->getContents());
            }
        }
    }

    /**
     * @return array<string, Category>
     */
    private function seedCategories(): array
    {
        $rows = [
            ['Silk', 'Lustrous filament and spun silks, from featherweight habotai to structured dupioni.'],
            ['Cotton', 'Combed and carded cotton wovens for shirting, dresswear and home textiles.'],
            ['Polyester', 'Printable, dimensionally stable polyester for volume production.'],
            ['Linen', 'Wet-spun linen and linen blends with a dry hand and natural slub.'],
            ['Blend', 'Engineered blends balancing drape, durability and cost.'],
            ['Technical Textiles', 'Performance constructions: coated, water-repellent and flame-retardant.'],
        ];

        $categories = [];

        foreach ($rows as $index => [$name, $description]) {
            $categories[$name] = Category::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $description,
                    'is_browsable' => true,
                    'is_active' => true,
                    'sort_order' => $index,
                ]
            );
        }

        return $categories;
    }

    /**
     * @return array<string, Pattern>
     */
    private function seedPatterns(): array
    {
        $patterns = [];

        foreach (['Solid', 'Floral', 'Jacquard', 'Geometric'] as $index => $name) {
            $patterns[$name] = Pattern::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true, 'sort_order' => $index]
            );
        }

        return $patterns;
    }

    private function attachImages(Fabric $fabric, int $swatch): void
    {
        $fabric->images()->delete();

        // Primary swatch plus three neighbours, so the detail gallery has depth.
        $indexes = [
            $this->swatchIndex($swatch),
            $this->swatchIndex($swatch + 4),
            $this->swatchIndex($swatch + 7),
            $this->swatchIndex($swatch + 9),
        ];

        foreach ($indexes as $position => $index) {
            $fabric->images()->create([
                'path' => "fabrics/swatch-{$index}.jpg",
                'alt' => "{$fabric->name} fabric swatch",
                'is_primary' => $position === 0,
                'sort_order' => $position,
            ]);
        }
    }

    private function swatchIndex(int $n): int
    {
        return ($n - 1) % 13 + 1;
    }

    private function weightClassFor(int $gsm): WeightClass
    {
        return match (true) {
            $gsm <= 120 => WeightClass::Light,
            $gsm <= 220 => WeightClass::Medium,
            default => WeightClass::Heavy,
        };
    }

    /**
     * @return list<array{name: string, category: string, pattern: string, composition: string, gsm: int, width: int, moq: int, lead: array{int, int}, short: string, description: string, featured?: bool}>
     */
    private function fabrics(): array
    {
        return [
            [
                'name' => 'Premium Gold Brocade',
                'category' => 'Silk', 'pattern' => 'Jacquard',
                'composition' => '60% Silk, 40% Polyester',
                'gsm' => 150, 'width' => 150, 'moq' => 500, 'lead' => [15, 20],
                'short' => 'Silk-polyester brocade with a raised metallic gold motif.',
                'description' => 'A silk and polyester blend brocade woven with an intricate gold motif. The dense float structure gives the surface a low sheen and a soft, weighty handle, making it well suited to occasionwear, bridal panels and decorative upholstery. Yarn-dyed rather than printed, so the pattern remains crisp after repeated dry cleaning.',
                'featured' => true,
            ],
            [
                'name' => 'Midnight Navy Velvet',
                'category' => 'Blend', 'pattern' => 'Solid',
                'composition' => '82% Viscose, 18% Silk',
                'gsm' => 280, 'width' => 140, 'moq' => 300, 'lead' => [18, 25],
                'short' => 'Dense viscose-silk pile velvet with a deep, liquid drape.',
                'description' => 'A short-pile velvet in a saturated midnight navy. The viscose-rich blend gives a pronounced light shift across the nap and a fluid drape that tailors cleanly into evening garments. Supplied with the pile running down; confirm nap direction on your cutting plan before bulk.',
                'featured' => true,
            ],
            [
                'name' => 'Embroidered Ivory Tulle',
                'category' => 'Polyester', 'pattern' => 'Floral',
                'composition' => '100% Polyester',
                'gsm' => 70, 'width' => 145, 'moq' => 200, 'lead' => [20, 28],
                'short' => 'Fine tulle ground with corded floral embroidery.',
                'description' => 'A featherweight tulle ground carrying a corded floral embroidery in tonal ivory. Light enough to layer over structured bases without adding bulk, with a scalloped selvedge available on request. Embroidery placement repeats every 68cm across the width.',
                'featured' => true,
            ],
            [
                'name' => 'Antique Gold Damask',
                'category' => 'Blend', 'pattern' => 'Jacquard',
                'composition' => '70% Polyester, 30% Cotton',
                'gsm' => 240, 'width' => 150, 'moq' => 500, 'lead' => [15, 22],
                'short' => 'Reversible damask with an aged gold and stone colourway.',
                'description' => 'A reversible damask whose satin and sateen floats invert across the design, giving two usable faces from one cloth. The polyester-cotton ground keeps dimensional stability high through finishing, and the muted gold reads as antique rather than bright.',
                'featured' => true,
            ],
            [
                'name' => 'Heritage Ivory Dupioni',
                'category' => 'Silk', 'pattern' => 'Solid',
                'composition' => '100% Silk',
                'gsm' => 110, 'width' => 110, 'moq' => 300, 'lead' => [16, 22],
                'short' => 'Crisp slub-textured silk with a dry, papery hand.',
                'description' => 'Woven from doupion yarn, this silk carries the irregular slub that gives dupioni its character. Crisp enough to hold a structured silhouette and a natural choice for bridal and formalwear. Slub distribution varies by lot; approve a cutting before bulk.',
            ],
            [
                'name' => 'Royal Emerald Jacquard',
                'category' => 'Silk', 'pattern' => 'Jacquard',
                'composition' => '65% Silk, 35% Polyester',
                'gsm' => 185, 'width' => 145, 'moq' => 400, 'lead' => [18, 24],
                'short' => 'Tonal emerald jacquard with a subtle geometric repeat.',
                'description' => 'A tonal jacquard in deep emerald, patterned through weave structure rather than colour contrast so the design reveals itself only as the light moves. Medium weight with enough body for jackets and structured dresses.',
            ],
            [
                'name' => 'Metallic Champagne Brocade',
                'category' => 'Blend', 'pattern' => 'Floral',
                'composition' => '55% Polyester, 45% Metallic Yarn',
                'gsm' => 215, 'width' => 140, 'moq' => 300, 'lead' => [20, 26],
                'short' => 'Champagne brocade shot through with metallic filament.',
                'description' => 'A brocade carrying metallic filament through both ground and motif, producing a warm champagne glow under direct light. The metallic content raises stiffness slightly — recommended for panels, bodices and trims rather than full drape.',
            ],
            [
                'name' => 'Slate Grey Organza',
                'category' => 'Polyester', 'pattern' => 'Solid',
                'composition' => '100% Polyester',
                'gsm' => 60, 'width' => 145, 'moq' => 200, 'lead' => [12, 18],
                'short' => 'Sheer, crisp organza that holds volume without weight.',
                'description' => 'A plain-weave organza with high transparency and a springy handle that holds gathers and pleats without additional interlining. Heat-set finish keeps the crispness stable through garment washing.',
            ],
            [
                'name' => 'Coastal Ivory Linen',
                'category' => 'Linen', 'pattern' => 'Solid',
                'composition' => '100% Linen',
                'gsm' => 190, 'width' => 150, 'moq' => 500, 'lead' => [14, 20],
                'short' => 'Wet-spun linen with a soft-washed finish and natural slub.',
                'description' => 'Wet-spun European flax woven and garment-washed to take the initial stiffness out of the cloth. The result is a soft, breathable linen with visible slub that softens further with wear. Expect 3-4% residual shrinkage; pre-shrunk finishing available on request.',
            ],
            [
                'name' => 'Rose Blush Charmeuse',
                'category' => 'Silk', 'pattern' => 'Solid',
                'composition' => '100% Silk',
                'gsm' => 75, 'width' => 140, 'moq' => 300, 'lead' => [15, 21],
                'short' => 'Lightweight satin-faced silk with a fluid bias drape.',
                'description' => 'A satin-weave silk with a lustrous face and matte reverse, cut most effectively on the bias where its drape is at its best. Well suited to slip dresses, linings and lightweight blouses.',
            ],
            [
                'name' => 'Navy Herringbone Twill',
                'category' => 'Cotton', 'pattern' => 'Geometric',
                'composition' => '98% Cotton, 2% Elastane',
                'gsm' => 260, 'width' => 150, 'moq' => 800, 'lead' => [12, 18],
                'short' => 'Stretch cotton herringbone for structured tailoring.',
                'description' => 'A compact herringbone twill with a small elastane content for comfort stretch and recovery. Yarn-dyed in navy for colour depth that survives repeated laundering, and mercerised for surface smoothness.',
            ],
            [
                'name' => 'Ivory Floral Voile',
                'category' => 'Cotton', 'pattern' => 'Floral',
                'composition' => '100% Cotton',
                'gsm' => 85, 'width' => 145, 'moq' => 500, 'lead' => [12, 16],
                'short' => 'Fine combed cotton voile with a discharge-printed floral.',
                'description' => 'A high-count combed cotton voile, semi-sheer and cool against the skin. The floral is discharge printed for a soft hand with no surface build-up. Reactive dyes give strong wash fastness at 40C.',
            ],
            [
                'name' => 'Graphite Geometric Sateen',
                'category' => 'Polyester', 'pattern' => 'Geometric',
                'composition' => '92% Polyester, 8% Elastane',
                'gsm' => 205, 'width' => 150, 'moq' => 600, 'lead' => [14, 20],
                'short' => 'Four-way stretch sateen with a tonal geometric print.',
                'description' => 'A sateen-faced stretch woven with four-way recovery, digitally printed with a fine tonal geometric. Digital printing removes screen-count limits on colour, so bespoke colourways carry no additional setup charge above the MOQ.',
            ],
            [
                'name' => 'Sand Textured Matelasse',
                'category' => 'Blend', 'pattern' => 'Geometric',
                'composition' => '60% Cotton, 40% Polyester',
                'gsm' => 320, 'width' => 140, 'moq' => 400, 'lead' => [20, 28],
                'short' => 'Double-cloth matelasse with a quilted relief surface.',
                'description' => 'A double-cloth construction that produces a raised, quilted relief without wadding. Heavy enough for outerwear, cushions and headboards while remaining workable on standard industrial machines.',
            ],
            [
                'name' => 'Emerald Silk Georgette',
                'category' => 'Silk', 'pattern' => 'Solid',
                'composition' => '100% Silk',
                'gsm' => 65, 'width' => 140, 'moq' => 250, 'lead' => [15, 21],
                'short' => 'Crinkled crepe silk with a matte finish and soft flow.',
                'description' => 'Highly twisted yarns give georgette its faint crinkle and matte surface. Light, airy and forgiving in movement, it suits layered dresses, scarves and full sleeves. Slight width variation is inherent to the crepe finish.',
            ],
            [
                'name' => 'Chalk White Poplin',
                'category' => 'Cotton', 'pattern' => 'Solid',
                'composition' => '100% Cotton',
                'gsm' => 120, 'width' => 150, 'moq' => 1000, 'lead' => [10, 15],
                'short' => 'Crisp high-count poplin for volume shirting.',
                'description' => 'A tightly woven 120s poplin with a smooth, cool surface and clean press retention. Our highest-volume shirting quality, held in stock in white and available in a 24-colour standard range.',
            ],
            [
                'name' => 'Stone Linen Blend Chambray',
                'category' => 'Linen', 'pattern' => 'Solid',
                'composition' => '55% Linen, 45% Cotton',
                'gsm' => 165, 'width' => 145, 'moq' => 600, 'lead' => [14, 20],
                'short' => 'Linen-cotton chambray with softened slub and easy drape.',
                'description' => 'A linen-cotton chambray that keeps linen character while gaining cotton stability and reduced creasing. Woven with a white weft against a stone warp for a subtly heathered surface.',
            ],
            [
                'name' => 'Ink Floral Crepe de Chine',
                'category' => 'Polyester', 'pattern' => 'Floral',
                'composition' => '100% Polyester',
                'gsm' => 95, 'width' => 150, 'moq' => 500, 'lead' => [12, 18],
                'short' => 'Matte crepe with a photographic digital floral.',
                'description' => 'A matte crepe de chine reproducing photographic floral artwork at full digital resolution. Excellent colour depth on dark grounds and a fluid drape that suits blouses and full skirts.',
            ],
            [
                'name' => 'Bronze Metallic Taffeta',
                'category' => 'Blend', 'pattern' => 'Solid',
                'composition' => '70% Polyester, 30% Nylon',
                'gsm' => 130, 'width' => 145, 'moq' => 300, 'lead' => [16, 22],
                'short' => 'Shot taffeta with a two-tone bronze iridescence.',
                'description' => 'Woven with contrasting warp and weft to create a shot, two-tone iridescence that shifts between bronze and copper. Crisp with a characteristic rustle, holding structured volume in skirts and sleeves.',
            ],
            [
                'name' => 'Oatmeal Wool Blend Flannel',
                'category' => 'Blend', 'pattern' => 'Solid',
                'composition' => '65% Wool, 35% Polyester',
                'gsm' => 300, 'width' => 150, 'moq' => 400, 'lead' => [22, 30],
                'short' => 'Brushed wool-blend flannel with a soft, dry surface.',
                'description' => 'A milled and lightly brushed flannel with a dry, warm handle. The polyester content improves abrasion resistance and reduces pilling while keeping the wool character. Suited to tailored coats and trousers.',
            ],
            [
                'name' => 'Charcoal Ripstop Technical',
                'category' => 'Technical Textiles', 'pattern' => 'Geometric',
                'composition' => '100% Recycled Polyester',
                'gsm' => 145, 'width' => 150, 'moq' => 1000, 'lead' => [18, 25],
                'short' => 'Recycled ripstop with a durable water-repellent finish.',
                'description' => 'A GRS-track recycled polyester ripstop with a reinforcing grid weave that arrests tear propagation. Finished with a PFC-free durable water repellent rated to 4 washes at 40C. Certification documentation supplied per lot.',
            ],
            [
                'name' => 'Slate Coated Canvas',
                'category' => 'Technical Textiles', 'pattern' => 'Solid',
                'composition' => '100% Cotton, PU Coated',
                'gsm' => 340, 'width' => 140, 'moq' => 800, 'lead' => [20, 28],
                'short' => 'PU-coated cotton canvas with a wipe-clean face.',
                'description' => 'A heavy cotton canvas with a polyurethane face coating, giving a wipe-clean surface and light water resistance while keeping the cotton reverse. Used for bags, aprons and light upholstery. Not suitable for high-heat pressing.',
            ],
            [
                'name' => 'Ecru Cotton Jacquard',
                'category' => 'Cotton', 'pattern' => 'Jacquard',
                'composition' => '100% Cotton',
                'gsm' => 230, 'width' => 150, 'moq' => 500, 'lead' => [16, 22],
                'short' => 'Undyed cotton jacquard with a tonal botanical repeat.',
                'description' => 'Woven undyed so the pattern reads purely through structure and light. Piece-dyeing after weaving is available if you want the design in colour while keeping the tonal effect.',
            ],
            [
                'name' => 'Blush Linen Gauze',
                'category' => 'Linen', 'pattern' => 'Solid',
                'composition' => '100% Linen',
                'gsm' => 105, 'width' => 140, 'moq' => 400, 'lead' => [15, 21],
                'short' => 'Open-weave linen gauze, airy with a relaxed crumple.',
                'description' => 'An open, low-density linen weave that reads almost sheer against the light and settles into a relaxed crumple rather than sharp creases. Popular for resortwear, curtains and layered summer dresses.',
            ],
        ];
    }
}
