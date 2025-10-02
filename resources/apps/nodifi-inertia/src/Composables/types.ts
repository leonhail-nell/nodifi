import type { ErrorBag, Errors, Page, PageProps } from '@inertiajs/core';

export interface InertiaPage extends Page<PageProps> {
  [key: string]: unknown;
  errors: Errors & ErrorBag;
  tenant: App.Data.TenantData;
  user: App.Data.UserData;
  notification: App.Data.NotificationData;
  route: string;
  afx?: boolean;
}
