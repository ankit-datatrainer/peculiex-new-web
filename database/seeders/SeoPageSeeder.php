<?php

namespace Database\Seeders;

use App\Models\SeoPage;
use App\Support\SeoContent;
use Illuminate\Database\Seeder;

class SeoPageSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SeoContent::pages() as $key => $page) {
            // firstOrCreate so re-seeding never overwrites edits made in the admin
            SeoPage::firstOrCreate(['page_key' => $key], $page);
        }
    }
}
