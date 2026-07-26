<?php

namespace Database\Seeders;

use App\Models\Certification;
use App\Models\CoreValue;
use App\Models\ProcessStep;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedProcessSteps();
        $this->seedCoreValues();
        $this->seedCertifications();
        $this->seedTestimonials();
    }

    private function seedProcessSteps(): void
    {
        $steps = [
            ['Fabric Selection & Inquiry', 'We start from your brief — composition, weight, width, hand feel, target price and volume — and shortlist qualities that genuinely meet it rather than the closest thing in stock.', 'magnifying-glass'],
            ['Factory Audit & Matching', 'We match the specification to mills we have audited in person, checking loom capability, finishing capacity and current order book so your delivery date is realistic before you commit.', 'clipboard-document-check'],
            ['Sample Development', 'Lab dips and hangers are developed against your standards and couriered for approval. Nothing enters bulk production until you have signed off the physical sample.', 'scissors'],
            ['Quality Control & Inspection', 'In-house lab testing plus pre-production, during-production and final random inspection at AQL 2.5, with loading supervision on request.', 'beaker'],
            ['Global Logistics & Shipping', 'We handle export documentation, consolidation and freight booking by sea or air, and stay on the shipment until it clears at your port.', 'truck'],
        ];

        foreach ($steps as $index => [$title, $body, $icon]) {
            ProcessStep::query()->updateOrCreate(
                ['title' => $title],
                ['body' => $body, 'icon' => $icon, 'is_active' => true, 'sort_order' => $index]
            );
        }
    }

    private function seedCoreValues(): void
    {
        $values = [
            ['Integrity', 'We quote what a mill can actually deliver. If a date or a price is not achievable we say so before you plan around it.', 'shield-check'],
            ['Quality', 'Every order passes documented inspection before it ships. Test reports travel with the goods, not on request.', 'check-badge'],
            ['Innovation', 'We track new constructions, recycled inputs and finishing techniques so your range has somewhere to go next season.', 'light-bulb'],
        ];

        foreach ($values as $index => [$title, $body, $icon]) {
            CoreValue::query()->updateOrCreate(
                ['title' => $title],
                ['body' => $body, 'icon' => $icon, 'is_active' => true, 'sort_order' => $index]
            );
        }
    }

    /**
     * Seeded inactive on purpose. A certification claim is a legal statement —
     * these stay hidden on the public site until real credentials are supplied.
     */
    private function seedCertifications(): void
    {
        $certifications = [
            ['OEKO-TEX Standard 100', null, 'Tests finished textiles for regulated and harmful substances against limits set for skin contact.'],
            ['Global Recycled Standard', null, 'Chain-of-custody verification for recycled content, including social and environmental criteria in processing.'],
            ['ISO 9001', null, 'Quality management system certification covering documented process control and continuous improvement.'],
        ];

        foreach ($certifications as $index => [$name, $number, $description]) {
            Certification::query()->updateOrCreate(
                ['name' => $name],
                [
                    'standard_number' => $number,
                    'description' => $description,
                    'is_active' => false,
                    'sort_order' => $index,
                ]
            );
        }
    }

    /**
     * Placeholder testimonials with invented companies. Replace with real,
     * attributable quotes before launch.
     */
    private function seedTestimonials(): void
    {
        $testimonials = [
            [
                'They turned a vague brief about "something like a dupioni but cheaper" into three hangers inside two weeks, and the bulk matched the approved sample exactly.',
                'Head of Sourcing', 'Northbank Studio',
            ],
            [
                'The inspection reports arrive before the shipment does. That alone has removed most of the guesswork from our intake process.',
                'Production Manager', 'Verano Apparel',
            ],
            [
                'We needed 40,000 metres across six colourways with a hard delivery date. They flagged the one colour that would slip and re-planned it before we lost the window.',
                'Merchandising Director', 'Atlas & Field',
            ],
        ];

        foreach ($testimonials as $index => [$quote, $title, $company]) {
            Testimonial::query()->updateOrCreate(
                ['company' => $company],
                [
                    'quote' => $quote,
                    'author_name' => 'Client reference available on request',
                    'author_title' => $title,
                    'is_active' => true,
                    'sort_order' => $index,
                ]
            );
        }
    }
}
