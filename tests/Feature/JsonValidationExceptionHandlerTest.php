<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class JsonValidationExceptionHandlerTest extends TestCase
{
    /** @test */
    public function it_returns_erroneous_fields_in_response_payload(): void
    {
        Route::post('test-json-validation-message', function (Request $request) {
            Validator::validate($request->all(), [
                'first' => ['required'],
            ], [
                'first.required' => 'Haydn said that I said that we should not couple messages to tests.',
            ]);
        });

        $this
            ->postJson('test-json-validation-message')
            ->assertStatus(400)
            ->assertJsonStructure([
                'status',
                'message',
                'fields',
            ])
            ->assertJsonPath('status', 'error')
            ->assertJsonPath('message.0', 'Haydn said that I said that we should not couple messages to tests.')
            ->assertJsonPath('fields.0', 'first');
    }
}
