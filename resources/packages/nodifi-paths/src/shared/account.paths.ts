/**
 * Shared account management paths
 */
export const accountPaths = {
  accountSettings: {
    path: 'account-settings',
    href: () => '/account-settings' as const,
    twoFactorSetup: {
      path: 'two-factor-setup',
      href: () => '/account-settings/two-factor-setup' as const,
    },
  },
} as const;
