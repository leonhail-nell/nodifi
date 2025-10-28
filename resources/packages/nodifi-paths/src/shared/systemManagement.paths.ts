export const systemManagement = {
  systemManagement: {
    path: 'system-management',
    href: () => '/system-management' as const,
    integrations: {
      path: 'integrations',
      href: () => '/system-management/integrations' as const,
    },
    groupSettings: {
      path: 'group-settings',
      href: () => '/system-management/group-settings' as const,
    },
  },
} as const;
