<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Precedent;

class PrecedentSeeder extends Seeder
{
    public function run(): void
    {
        $precedents = [
            [
                'title' => 'Donoghue v Stevenson',
                'description' => 'Landmark case establishing the modern concept of negligence and duty of care',
                'case_reference' => 'UKHL 1932',
                'jurisdiction' => 'United Kingdom (Applied in Nigeria)',
                'relevance_score' => 95.50,
                'citation' => '[1932] AC 562',
                'key_principles' => 'Neighbor principle, duty of care, negligence',
                'year_decided' => 1932,
            ],
            [
                'title' => 'Odukoya v State',
                'description' => 'Nigerian case on constitutional rights and fair hearing',
                'case_reference' => 'SC/Nigeria/2018',
                'jurisdiction' => 'Nigeria - Supreme Court',
                'relevance_score' => 92.00,
                'citation' => '(2018) 15 NWLR (Pt. 1642) 321',
                'key_principles' => 'Fair hearing, constitutional rights, due process',
                'year_decided' => 2018,
            ],
            [
                'title' => 'A-G Federation v A-G Abia State',
                'description' => 'Federalism and state powers case regarding resource control',
                'case_reference' => 'SC/Nigeria/2002',
                'jurisdiction' => 'Nigeria - Supreme Court',
                'relevance_score' => 88.75,
                'citation' => '(2002) 6 NWLR (Pt. 763) 264',
                'key_principles' => 'Federalism, state autonomy, resource allocation',
                'year_decided' => 2002,
            ],
        ];

        foreach ($precedents as $precedent) {
            Precedent::create($precedent);
        }
    }
}
