<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            SectionTemplateSeeder::class,
            FaqSectionFieldSeeder::class,
            CitySeoSectionsSeeder::class,
            HtmlComponentSectionsSeeder::class,
            HtmlComponentSectionsV2Seeder::class,
            HtmlComponentSectionsV3Seeder::class,
            HtmlComponentSectionsV4Seeder::class,
            HtmlComponentSectionsV5Seeder::class,
            SitemapPageSeeder::class,
            CareersPageSeeder::class, // after SitemapPageSeeder: reuses its Breadcrumb & CTA Banner sections
            HtmlComponentSectionsV6Seeder::class,
            HtmlComponentSectionsV7Seeder::class,
            MediaPageSeeder::class, // last: reuses sections from the seeders above
        ]);
    }
}
