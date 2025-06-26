<?php

use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
)->group('Platforms');

describe('PlatformController', function () {
    it('returns nodifi view for nodifi platform', function () {
        $this->call('GET', 'http://nodifi-portal.test/testing')
            ->assertViewIs('nodifi');
    });

    it('returns afx view for afx platform', function () {
        $this->call('GET', 'http://asset-finance-exchange.test/testing')
            ->assertViewIs('afx');
    });

    it('returns introducer-portal view for introducer platform', function () {
        $this->call('GET', 'http://pilot.introducer-portal.test/testing')
            ->assertViewIs('introducer-portal');
    });
});
