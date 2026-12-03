<?php

namespace Tests\Feature;

use Tests\TestCase;

class SeoPageApiTest extends TestCase
{
    public function test_store_validation_errors_are_returned_as_json(): void
    {
        $this->withoutMiddleware();

        $this->post('/api/admin/seo-pages', [])
            ->assertStatus(422)
            ->assertJson([
                'status' => false,
                'message' => 'Validation failed',
            ])
            ->assertJsonStructure([
                'errors' => ['page_id', 'meta_title', 'meta_keyword', 'meta_description'],
            ]);
    }
}
