<?php

namespace Database\Seeders;

use App\Enums\PlaceContentEnum;
use App\Models\Guide;
use App\Models\Place;
use App\Services\ContentService;
use Illuminate\Database\Seeder;

class GuideSeeder extends Seeder
{
    public function run(): void
    {
        Guide::factory(10)->create();
    }
}
