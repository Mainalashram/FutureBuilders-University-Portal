<?php

namespace Database\Seeders;

use App\Enums\UniversityType;
use App\Models\University;
use Illuminate\Database\Seeder;

// The universities whose logos the project has had from the beginning.
// Only what the first version of the site said about them is filled in, the rest stays empty until somebody adds it.
// الجامعات التي كانت شعاراتها في المشروع منذ البداية
// ويُملأ فقط ما ذكره الموقع الأول عنها، ويبقى الباقي فارغًا إلى أن يضيفه أحد
class UniversitySeeder extends Seeder
{
    public function run(): void
    {
        $state = UniversityType::State;
        $private = UniversityType::Private;

        $universities = [
            ['İstanbul Üniversitesi', $state, 'İstanbul', 'istanbul', [
                'languages' => ['tr', 'en'],
                'accepts_yos' => true,
                'accepts_sat' => true,
                'requirements' => 'İÜYÖS 2023',
                'registration_starts_on' => '2023-07-13',
                'registration_ends_on' => '2023-07-20',
                'results_on' => '2023-07-27',
                'admission_on' => '2023-08-07',
                'registration_link' => 'https://iskop.istanbul.edu.tr/idmservice/login?app=0cfe18fdd4a2b51513ed64b988359f80&redirectUrl=https://oss.istanbul.edu.tr/yos/idm&lang=tr',
            ]],
            ['Ankara Üniversitesi', $state, 'Ankara', 'ankara', []],
            ['Atatürk Üniversitesi', $state, 'Erzurum', 'ataturk', []],
            ['Kütahya Dumlupınar Üniversitesi', $state, 'Kütahya', 'dumlupinar', ['accepts_yos' => true]],
            ['Yıldız Teknik Üniversitesi', $state, 'İstanbul', 'yildiz-teknik', []],
            ['Bahçeşehir Üniversitesi', $private, 'İstanbul', 'bahcesehir', [
                'languages' => ['en'],
                'accepts_diploma' => true,
                'registration_starts_on' => '2023-07-13',
                'admission_within_hours' => 24,
                'registration_link' => 'https://bit.ly/905392326630',
            ]],
            ['Altınbaş Üniversitesi', $private, 'İstanbul', 'altinbas', []],
            ['İstanbul Aydın Üniversitesi', $private, 'İstanbul', 'istanbul-aydin', []],
            ['İstanbul Medipol Üniversitesi', $private, 'İstanbul', 'istanbul-medipol', []],
            ['İstanbul Nişantaşı Üniversitesi', $private, 'İstanbul', 'nisantasi', []],
        ];

        foreach ($universities as [$name, $type, $city, $logo, $details]) {
            University::firstOrCreate(['name' => $name], $details + [
                'type' => $type,
                'city' => $city,
                'languages' => [],
                'logo' => "img/universities/$logo.webp",
            ]);
        }
    }
}
