<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([UniversitySeeder::class, ArticleSeeder::class]);

        // Two accounts to try the site with. Their password can be read by everybody here,
        // so they are made only on the computer of a developer and never on a real server.
        // حسابان لتجربة الموقع، وكلمة سرهما مكتوبة هنا أمام الجميع
        // لذلك يُنشآن على حاسوب المطوّر فقط ولا يُنشآن أبدًا على خادم حقيقي
        if (app()->isLocal()) {
            foreach (['admin@example.com' => true, 'student@example.com' => false] as $email => $isAdmin) {
                User::firstWhere('email', $email) ?? User::factory()->create([
                    'name' => $isAdmin ? 'Sample' : 'Student',
                    'surname' => $isAdmin ? 'Admin' : 'Example',
                    'email' => $email,
                    'password' => 'password',
                    'birth_date' => null,
                    'nationality' => null,
                    'gender' => null,
                    'is_admin' => $isAdmin,
                ]);
            }
        }
    }
}
