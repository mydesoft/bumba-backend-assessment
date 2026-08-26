<?php

use App\Modules\User\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

uses(RefreshDatabase::class);

it('can get user achievements', function(){

    $user = User::create([
        'name' => fake()->name(),
        'email' => fake()->unique()->safeEmail(),
        'account_number' => '8132303140',
        'bank_code' => '305',
        "badge_id" => null,
    ]);

    $response = $this->getJson("/user/{$user->id}/achievements");

    expect($response->json('data'))->toBeArray();

    $response->assertStatus(Response::HTTP_OK);
});

it('cannot get user achievements with wrong user ID', function(){

    $id = Str::uuid();
    $response = $this->getJson("/user/{$id}/achievements");

    expect($response->json('data'))->toBeEmpty();

    $response->assertStatus(Response::HTTP_NOT_FOUND);
});
