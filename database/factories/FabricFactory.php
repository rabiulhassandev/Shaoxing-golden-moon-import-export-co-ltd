<?php

namespace Database\Factories;

use App\Enums\WeightClass;
use App\Models\Category;
use App\Models\Fabric;
use App\Models\Pattern;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Fabric>
 */
class FabricFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = sprintf(
            '%s %s %s',
            fake()->randomElement(['Premium', 'Royal', 'Midnight', 'Metallic', 'Heritage', 'Coastal']),
            fake()->randomElement(['Gold', 'Navy', 'Ivory', 'Emerald', 'Slate', 'Rose']),
            fake()->unique()->randomElement([
                'Brocade', 'Velvet', 'Jacquard', 'Tulle', 'Twill', 'Satin',
                'Chiffon', 'Poplin', 'Crepe', 'Georgette', 'Organza', 'Taffeta',
                'Damask', 'Voile', 'Sateen', 'Shantung', 'Faille', 'Matelasse',
                'Gabardine', 'Broadcloth', 'Cambric', 'Dupioni', 'Habotai', 'Charmeuse',
            ]),
        );

        $minLead = fake()->numberBetween(10, 25);
        $weightGsm = fake()->numberBetween(60, 320);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            // Reuse the existing lookup rows when there are any: fabrics share a
            // small fixed set of categories and patterns rather than owning one each.
            'category_id' => Category::query()->inRandomOrder()->value('id') ?? Category::factory(),
            'pattern_id' => Pattern::query()->inRandomOrder()->value('id') ?? Pattern::factory(),
            'weight_class' => $this->weightClassFor($weightGsm),
            'composition' => $this->composition(),
            'weight_gsm' => $weightGsm,
            'width_cm' => fake()->randomElement([110, 140, 145, 150, 280]),
            'moq_meters' => fake()->randomElement([100, 200, 300, 500, 1000]),
            'lead_time_min_days' => $minLead,
            'lead_time_max_days' => $minLead + fake()->numberBetween(3, 10),
            'short_description' => fake()->sentence(10),
            'description' => fake()->paragraphs(2, true),
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (): array => ['is_featured' => true]);
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => ['is_active' => false]);
    }

    private function weightClassFor(int $gsm): WeightClass
    {
        return match (true) {
            $gsm <= 120 => WeightClass::Light,
            $gsm <= 220 => WeightClass::Medium,
            default => WeightClass::Heavy,
        };
    }

    private function composition(): string
    {
        $primary = fake()->randomElement(['Silk', 'Cotton', 'Polyester', 'Linen', 'Viscose']);
        $secondary = fake()->randomElement(['Polyester', 'Cotton', 'Elastane', 'Nylon']);

        if ($primary === $secondary) {
            return "100% {$primary}";
        }

        $split = fake()->randomElement([60, 65, 70, 80]);

        return "{$split}% {$primary}, ".(100 - $split)."% {$secondary}";
    }
}
