<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Demo company facts. Every value here is editable from the admin panel;
     * the credibility figures and contact details are placeholders awaiting
     * confirmation from the business.
     */
    public function run(): void
    {
        SiteSetting::query()->updateOrCreate(['id' => 1], [
            'company_name' => 'Shaoxing Golden Moon',
            'legal_name' => 'Shaoxing Golden Moon Import & Export Co., Ltd.',
            'tagline' => 'Curators of exceptional global fabrics',

            'hero_eyebrow' => 'Fabric sourcing from China',
            'hero_heading' => 'Your Renowned Partner in Premium Global Fabric Sourcing',
            'hero_subheading' => 'We connect international designers and brands with audited mills across China — matched on specification, verified on quality, delivered on schedule.',

            'about_heading' => 'A Decade of Expertise, Built on Trust',
            'about_intro' => 'Shaoxing Golden Moon is a fabric sourcing partner for international buyers. We sit between the mills of Zhejiang and the design studios of Europe, North America and the Middle East — translating a technical brief into verified, shippable cloth.',
            'mission' => 'To give international buyers direct, dependable access to Chinese textile capacity without sacrificing quality, transparency or delivery certainty.',
            'vision' => 'To be the sourcing partner global brands name first when they need fabric from China.',

            'years_experience' => 15,
            'countries_served' => 50,
            'annual_volume' => '1 Million+ metres',
            'clients_served' => 500,

            'address_line_1' => 'No. 123, Keqiao Textile City Road',
            'address_line_2' => 'Shaoxing, Zhejiang, China, 312030',
            'phone' => '+86-575-8888-9999',
            'fax' => '+86-575-8888-9000',
            'email' => 'info@example.com',
            'sales_email' => 'sales@example.com',

            'linkedin_url' => null,
            'facebook_url' => null,
            'youtube_url' => null,
        ]);
    }
}
