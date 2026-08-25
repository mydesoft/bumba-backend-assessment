<?php

namespace Database\Seeders;

use App\Modules\Achievement\Enums\AchievementStatusEnum;
use App\Modules\Achievement\Models\Achievement;
use App\Modules\Badge\Enums\BadgeStatusEnum;
use App\Modules\Badge\Models\Badge;
use App\Modules\User\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::transaction(function () {
            User::query()->create($this->user());
            Achievement::query()->upsert($this->achievements(), 'name');
            Badge::query()->create($this->badges());
        });
    }


    private function user(): array
    {
        return
            [
                'id' => Str::uuid(),
                'name' => 'John Doe',
                'email' => 'jondoe@gmail.com',
            ];
    }

    private function badges(): array
    {
        return
            [
                'id' => Str::uuid(),
                'name' => 'Advanced',
                'slug' => 'advanced',
                'value' => 8,
                'step' => 1,
                'status' => BadgeStatusEnum::ACTIVE->value,
            ];
    }

    private function achievements(): array
    {
        return [
            [
                'id' => Str::uuid(),
                'name' => 'First Purchase',
                'slug' => 'first-purchase',
                'step' => 1,
                'requirement' => 1,
                'status' => AchievementStatusEnum::ACTIVE->value,
            ],
            [
                'id' => Str::uuid(),
                'name' => '5 Purchases',
                'slug' => '5-purchases',
                'step' => 2,
                'requirement' => 5,
                'status' => AchievementStatusEnum::ACTIVE->value,
            ],
            [
                'id' => Str::uuid(),
                'name' => '9 Purchases',
                'slug' => '9-purchases',
                'step' => 3,
                'requirement' => 9,
                'status' => AchievementStatusEnum::ACTIVE->value,
            ],
            [
                'id' => Str::uuid(),
                'name' => '14 Purchases',
                'slug' => '14-purchases',
                'step' => 4,
                'requirement' => 14,
                'status' => AchievementStatusEnum::ACTIVE->value,
            ],
            [
                'id' => Str::uuid(),
                'name' => '19 Purchases',
                'slug' => '19-purchases',
                'step' => 5,
                'requirement' => 19,
                'status' => AchievementStatusEnum::ACTIVE->value,
            ],
        ];
    }
}
