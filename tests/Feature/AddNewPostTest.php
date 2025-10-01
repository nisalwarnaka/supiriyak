<?php

namespace Tests\Feature;

use App\Models\AddNewPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AddNewPostTest extends TestCase
{
    /**
     * A basic feature test example.
     */

    use RefreshDatabase;

    public function test_add_new_post():void
    {
        $Data = AddNewPost::factory()->make()->toArray();

        $response = $this->postJson('/api/add-new-post', $Data);

        $response->assertStatus(201)->assertJson(['message'=>'Advertisement is successfully created']);

        $this->assertDatabaseHas('add_new_posts',[
            'vehicle_category'=> $Data['vehicle_category'],
            'vehicle_type'=> $Data['vehicle_type'],
            'vehicle_brand'=> $Data['vehicle_brand'],
            'vehicle_model'=> $Data['vehicle_model'],
            'manufacture_year'=> $Data['manufacture_year'],
            'register_year'=> $Data['register_year'],
            'register_number'=> $Data['register_number'],
            'mileage'=> $Data['mileage'],
            'previous_owners_count'=> $Data['previous_owners_count'],
            'document_type'=> $Data['document_type'],
        ]);


    }

    public function test_add_new_post_with_same_data():void
    {
        $data = AddNewPost::factory()->create()->toArray();

        $response = $this->postJson('/api/add-new-post', $data);

        $response->assertStatus(409)->assertJson(['message'=>'This Vehicle is already registered with this register_number']);

    }
}
