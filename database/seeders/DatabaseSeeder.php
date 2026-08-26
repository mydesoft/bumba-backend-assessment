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
            Badge::query()->upsert($this->badges(), 'name');
        });
    }


    private function user(): array
    {
        return
            [
                'id' => Str::uuid(),
                'name' => 'John Doe',
                'email' => 'jondoe@gmail.com',
                'account_number' => 8132303140,
                'bank_code' => 305,
            ];
    }

    private function badges(): array
    {
        return[
            [
                'id' => Str::uuid(),
                'name' => 'Starter Badge',
                'slug' => 'starter',
                'value' => 1,
                'step' => 1,
                'status' => BadgeStatusEnum::ACTIVE->value,
            ],
            [
                'id' => Str::uuid(),
                'name' => 'Intermediate Badge',
                'slug' => 'intermediate',
                'value' => 5,
                'step' => 2,
                'status' => BadgeStatusEnum::ACTIVE->value,
            ],
            [
                'id' => Str::uuid(),
                'name' => 'Advanced Badge',
                'slug' => 'advanced',
                'value' => 8,
                'step' => 3,
                'status' => BadgeStatusEnum::ACTIVE->value,
            ],
            [
                'id' => Str::uuid(),
                'name' => 'Ultimate Badge',
                'slug' => 'ultimate',
                'value' => 11,
                'step' => 4,
                'status' => BadgeStatusEnum::ACTIVE->value,
            ],
        ];
    }

    private function achievements(): array
    {
        return [
            [
                'id' => Str::uuid(),
                'name' => 'First Purchase Achievement',
                'slug' => 'first-purchase',
                'step' => 1,
                'requirement' => 1,
                'status' => AchievementStatusEnum::ACTIVE->value,
            ],
            [
                'id' => Str::uuid(),
                'name' => '5 Purchases Achievement',
                'slug' => '5-purchases',
                'step' => 2,
                'requirement' => 5,
                'status' => AchievementStatusEnum::ACTIVE->value,
            ],
            [
                'id' => Str::uuid(),
                'name' => '9 Purchases Achievement',
                'slug' => '9-purchases',
                'step' => 3,
                'requirement' => 9,
                'status' => AchievementStatusEnum::ACTIVE->value,
            ],
            [
                'id' => Str::uuid(),
                'name' => '13 Purchases Achievement',
                'slug' => '13-purchases',
                'step' => 4,
                'requirement' => 13,
                'status' => AchievementStatusEnum::ACTIVE->value,
            ],
            [
                'id' => Str::uuid(),
                'name' => '17 Purchases Achievement',
                'slug' => '17-purchases',
                'step' => 5,
                'requirement' => 17,
                'status' => AchievementStatusEnum::ACTIVE->value,
            ],
            [
                'id' => Str::uuid(),
                'name' => ' 21 Purchases Achievement',
                'slug' => '21-purchases',
                'step' => 6,
                'requirement' => 21,
                'status' => AchievementStatusEnum::ACTIVE->value,
            ],
            [
                'id' => Str::uuid(),
                'name' => '25 Purchases Achievement',
                'slug' => '25-purchases',
                'step' => 7,
                'requirement' => 25,
                'status' => AchievementStatusEnum::ACTIVE->value,
            ],
            [
                'id' => Str::uuid(),
                'name' => '29 Purchases Achievement',
                'slug' => '29-purchases',
                'step' => 8,
                'requirement' => 29,
                'status' => AchievementStatusEnum::ACTIVE->value,
            ],
            [
                'id' => Str::uuid(),
                'name' => '33 Purchases Achievement',
                'slug' => '33-purchases',
                'step' => 9,
                'requirement' => 33,
                'status' => AchievementStatusEnum::ACTIVE->value,
            ],
            [
                'id' => Str::uuid(),
                'name' => '37 Purchases',
                'slug' => '37-purchases',
                'step' => 10,
                'requirement' => 37,
                'status' => AchievementStatusEnum::ACTIVE->value,
            ],
        ];
    }
}
