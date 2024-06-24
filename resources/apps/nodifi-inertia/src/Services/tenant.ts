import { isLogo, type LogoType } from './logo';

export function getFallbackLogo(tenant: App.Data.TenantData): LogoType {
  return isLogo(tenant.theme.logo) ? tenant.theme.logo : 'nodifi';
}
