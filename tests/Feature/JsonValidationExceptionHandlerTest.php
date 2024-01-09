<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

uses(TestCase::class);

it('returns erroneous fields in response payload', function () {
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
});
