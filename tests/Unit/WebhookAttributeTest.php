<?php

declare(strict_types=1);

use App\Attributes\Webhook;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

uses(TestCase::class);

/**
 * Test the Webhook attribute class functionality.
 */
test('webhook attribute with default tags', function () {
    $webhook = new Webhook('user.created', 'POST', 'User created webhook');

    expect($webhook->name)->toBe('user.created');
    expect($webhook->getNormalizedMethod())->toBe('POST');
    expect($webhook->description)->toBe('User created webhook');
    expect($webhook->hasCustomTags())->toBeFalse();
    expect($webhook->getTags())->toBe(['Webhooks']);
});

test('webhook attribute with string tag', function () {
    $webhook = new Webhook('user.created', 'POST', 'User created webhook', tags: 'Users');

    expect($webhook->hasCustomTags())->toBeTrue();
    expect($webhook->getTags())->toBe(['Users']);
});

test('webhook attribute with array tags', function () {
    $webhook = new Webhook('user.created', 'POST', 'User created webhook', tags: ['Users', 'Authentication']);

    expect($webhook->hasCustomTags())->toBeTrue();
    expect($webhook->getTags())->toBe(['Users', 'Authentication']);
});

test('webhook attribute with null tags', function () {
    $webhook = new Webhook('user.created', 'POST', 'User created webhook', tags: null);

    expect($webhook->hasCustomTags())->toBeFalse();
    expect($webhook->getTags())->toBe(['Webhooks']);
});

test('webhook attribute to array includes tags', function () {
    $webhook = new Webhook('user.created', 'POST', 'User created webhook', tags: 'Users');

    $array = $webhook->toArray();

    expect($array)->toHaveKey('tags');
    expect($array['tags'])->toBe(['Users']);
    expect($array['name'])->toBe('user.created');
    expect($array['method'])->toBe('POST');
    expect($array['description'])->toBe('User created webhook');
});

test('webhook attribute validates empty string tag', function () {
    expect(fn () => new Webhook('user.created', 'POST', 'User created webhook', tags: ''))
        ->toThrow(ValidationException::class, 'Tag cannot be empty');
});

test('webhook attribute validates empty array tags', function () {
    expect(fn () => new Webhook('user.created', 'POST', 'User created webhook', tags: []))
        ->toThrow(ValidationException::class, 'Tags array cannot be empty');
});

test('webhook attribute validates empty string in array tags', function () {
    expect(fn () => new Webhook('user.created', 'POST', 'User created webhook', tags: ['Users', '']))
        ->toThrow(ValidationException::class, 'Tag cannot be empty');
});

test('webhook attribute validates whitespace only tag', function () {
    expect(fn () => new Webhook('user.created', 'POST', 'User created webhook', tags: '   '))
        ->toThrow(ValidationException::class, 'Tag cannot be empty');
});

test('webhook attribute validates whitespace only in array tags', function () {
    expect(fn () => new Webhook('user.created', 'POST', 'User created webhook', tags: ['Users', '   ']))
        ->toThrow(ValidationException::class, 'Tag cannot be empty');
});

test('webhook attribute handles single tag correctly', function () {
    $webhook = new Webhook('referral.created', 'POST', 'Referral created', tags: 'Referrals');

    expect($webhook->getTags())->toBe(['Referrals']);
    expect($webhook->hasCustomTags())->toBeTrue();
});

test('webhook attribute handles multiple tags correctly', function () {
    $webhook = new Webhook('referral.created', 'POST', 'Referral created', tags: ['Referrals', 'Events', 'Notifications']);

    expect($webhook->getTags())->toBe(['Referrals', 'Events', 'Notifications']);
    expect($webhook->hasCustomTags())->toBeTrue();
});

test('webhook attribute includes experimental disclaimer in description', function () {
    $webhook = new Webhook('user.created', 'POST', 'User created webhook');

    $descriptionWithDisclaimer = $webhook->getDescriptionWithDisclaimer();

    expect($descriptionWithDisclaimer)->toContain('User created webhook');
    expect($descriptionWithDisclaimer)->toContain('Webhooks are currently experimental. Payloads may change without notice.');
});

test('webhook attribute includes experimental disclaimer when no description', function () {
    $webhook = new Webhook('user.created', 'POST');

    $descriptionWithDisclaimer = $webhook->getDescriptionWithDisclaimer();

    expect($descriptionWithDisclaimer)->toContain('Webhook: user created');
    expect($descriptionWithDisclaimer)->toContain('Webhooks are currently experimental. Payloads may change without notice.');
});
