export const groups = {
  groups: {
    path: 'groups',
    href: () => '/groups' as const,
    create: {
      path: 'create',
      href: () => '/groups/create' as const,
    },
    group: {
      path: ':group',
      href: (group: string) => `/groups/${group}` as const,
      edit: {
        path: 'edit',
        href: (group: string) => `/groups/${group}/edit` as const,
      },
      overview: {
        path: 'overview',
        href: (group?: string) => `/groups/${group}/overview` as const,
      },
      members: {
        path: 'members',
        href: (group?: string) => `/groups/${group}/members` as const,
      },
    },
  },
} as const;
