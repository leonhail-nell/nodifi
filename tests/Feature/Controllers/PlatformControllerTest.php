<?php

use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
)->group('Platform');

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
        $this->call('GET', 'http://portal.introducer.test/testing')
            ->assertViewIs('introducer-portal');
    });

    it('returns customer-portal view for customer platform', function () {
        $this->call('GET', 'http://portal.customer.test/testing')
            ->assertViewIs('customer-portal');
    });
});
