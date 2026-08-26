<?php

use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

uses(RefreshDatabase::class);

it('can get create user purchase', function(){

    $user = User::create([
        'name' => fake()->name(),
        'email' => fake()->unique()->safeEmail(),
        'account_number' => '8132303140',
        'bank_code' => '305',
        "badge_id" => null,
    ]);

    $data = [
        'user_id' => $user->id,
        'product' => Str::random(12),
        'amount' => random_int(100, 9999),
    ];

    $response = $this->postJson("/api/purchase", $data);

    expect($response->json('data'))->toBeArray();

    $response->assertStatus(Response::HTTP_CREATED);
});

it('cannot create purchase with bad payload', function(){

    $id = Str::uuid();

    $data = [
        'user_id' => $id,
        'product' => Str::random(12),
        'amount' => Str::random(10),
    ];

    $response = $this->postJson("/api/purchase", $data);

    $response->assertStatus(Response::HTTP_FORBIDDEN);
});
