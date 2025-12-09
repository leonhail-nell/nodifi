export const organisations = {
  organisations: {
    path: 'organisations',
    href: () => '/organisations' as const,
    organisation: {
      path: ':id',
      href: (id: string) => `/organisations/${id}` as const,
      home: {
        path: 'home',
        href: (id: string) => `/organisations/${id}/home` as const,
      },
      introducer: {
        path: 'introducer',
        href: (id: string) => `/organisations/${id}/introducer` as const,
      },
      entityStructure: {
        path: 'entity-structure',
        href: (id: string) => `/organisations/${id}/entity-structure` as const,
      },
      relationships: {
        path: 'relationships',
        href: (id: string) => `/organisations/${id}/relationships` as const,
      },
      documents: {
        path: 'documents',
        href: (id: string) => `/organisations/${id}/documents` as const,
      },
      notes: {
        path: 'notes',
        href: (id: string) => `/organisations/${id}/notes` as const,
      },
      audit: {
        path: 'audit',
        href: (id: string) => `/organisations/${id}/audit` as const,
      },
    },
  },
} as const;
