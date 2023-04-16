import { ErrorBag, Errors, Page, PageProps } from '@inertiajs/core';

export interface InertiaPage extends Page<PageProps> {
    [key: string]: unknown;
    errors: Errors & ErrorBag;
    tenant: Tenant;
    user?: User;
}

export interface Tenant {
    data: {
        id: string;
        name: string;
        domain: string;
    };
}

export interface User {
    data: {
        id: string;
        username: string;
        email: string;
    };
}
