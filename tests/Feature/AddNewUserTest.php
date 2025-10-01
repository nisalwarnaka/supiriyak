<?php

namespace Tests\Feature;

use App\Models\AddNewUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AddNewUserTest extends TestCase
{
   use RefreshDatabase;
    public function test_add_new_user():void
    {
        $Data = AddNewUser::factory()->make()->toArray();

        $response = $this->postJson('/api/add-new-user',$Data);

        $response->assertStatus(201)->assertJson(['message'=>'User added successfully']);

        $this->assertDatabaseHas('add_new_users',$Data);
    }

    public function test_add_new_user_with_same_data():void
    {
        $Data = AddNewUser::factory()->create()->toArray();

        $response = $this->postJson('/api/add-new-user',$Data);

        $response->assertStatus(409)->assertJson(['message'=>'Email already exists']);

    }
}
