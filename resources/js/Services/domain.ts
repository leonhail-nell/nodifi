/**
 * Find the nodifi cloud equivelant domain for a given domain. If there is
 * no equivelant, it will return the TLD for production.
 */
export function nodifiCloudTld(domain: string) {
  const prefix = ['1', '2', '3', 'dev-'].filter((prefix) => domain.indexOf(`${prefix}nodifidata`) >= 0);

  if (prefix[0]) {
    return `${prefix[0]}nodificloud.com`;
  }

  return 'nodificloud.com';
}

/**
 * Construct tenant url from the tenant domain. Defaults to nodifi tenant.
 */
export function constructTenantUrl(domain: string) {
  return `https://${domain.split('.')[0] ?? 'nodifi'}.${nodifiCloudTld(window.location.href)}`;
}
