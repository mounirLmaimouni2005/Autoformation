<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class helloTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('hello');
         $response->assertViewIs('hello');
        $response->assertViewHas('message', 'Hello world');
        $response->assertSee('Hello world');
        $response->assertStatus(200);
    }
}
