export const groups = {
  groups: {
    path: 'groups',
    href: () => '/groups' as const,
    group: {
      path: ':group',
      href: (group: string) => `/groups/${group}` as const,
      overview: {
        path: 'overview',
        href: (group: string) => `/groups/${group}/overview` as const,
      },
    },
    createGroup: {
      path: 'create-group',
      href: () => '/groups/create-group' as const,
    },
  },
} as const;
