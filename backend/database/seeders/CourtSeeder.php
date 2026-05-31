<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Court;

class CourtSeeder extends Seeder
{
    public function run(): void
    {
        $courts = [
            [
                'name' => 'Supreme Court of Nigeria',
                'jurisdiction' => 'Federal',
                'location' => 'Abuja',
                'type' => 'Supreme Court',
                'description' => 'The highest court in Nigeria',
                'phone' => '+234-9-461-2900',
                'email' => 'info@supremecourt.gov.ng',
            ],
            [
                'name' => 'Court of Appeal Abuja',
                'jurisdiction' => 'Federal',
                'location' => 'Abuja',
                'type' => 'Court of Appeal',
                'description' => 'Appeals court for federal matters',
                'phone' => '+234-9-523-4567',
                'email' => 'info@appealcourt.gov.ng',
            ],
            [
                'name' => 'Federal High Court Lagos',
                'jurisdiction' => 'Federal',
                'location' => 'Lagos',
                'type' => 'Federal High Court',
                'description' => 'Federal jurisdiction court in Lagos',
                'phone' => '+234-1-234-5678',
                'email' => 'lagos@fhc.gov.ng',
            ],
            [
                'name' => 'Lagos State High Court',
                'jurisdiction' => 'State',
                'location' => 'Lagos',
                'type' => 'State High Court',
                'description' => 'State high court for Lagos',
                'phone' => '+234-1-345-6789',
                'email' => 'info@lagoshighcourt.gov.ng',
            ],
            [
                'name' => 'Abuja Magistrate Court',
                'jurisdiction' => 'Municipal',
                'location' => 'Abuja',
                'type' => 'Magistrate Court',
                'description' => 'Magistrate court for FCT Abuja',
                'phone' => '+234-9-678-9012',
                'email' => 'abuja@magistrate.gov.ng',
            ],
        ];

        foreach ($courts as $court) {
            Court::create($court);
        }
    }
}
