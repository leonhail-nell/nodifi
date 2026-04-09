export const organisations = {
  organisations: {
    path: 'organisations',
    href: () => '/organisations' as const,
    create: {
      path: 'create',
      href: () => '/organisations/create' as const,
    },
    organisation: {
      path: ':organisation',
      href: (organisation: string) => `/organisations/${organisation}` as const,
      edit: {
        path: 'edit',
        href: (organisation: string) => `/organisations/${organisation}/edit` as const,
      },
      home: {
        path: 'home',
        href: (organisation?: string) => `/organisations/${organisation}/home` as const,
      },
      applications: {
        path: 'applications',
        href: (organisation?: string) => `/organisations/${organisation}/applications` as const,
      },
      relatedApplications: {
        path: 'related-applications',
        href: (organisation?: string) => `/organisations/${organisation}/related-applications` as const,
      },
      duplicates: {
        path: 'duplicates',
        href: (organisation: string) => `/organisations/${organisation}/duplicates` as const,
      },
      introducer: {
        path: 'introducer',
        href: (organisation: string) => `/organisations/${organisation}/introducer` as const,
        applications: {
          path: 'applications',
          href: (organisation?: string) => `/organisations/${organisation}/introducer/applications` as const,
        },
      },
      entityStructure: {
        path: 'entity-structure',
        href: (organisation: string) => `/organisations/${organisation}/entity-structure` as const,
      },
      relationships: {
        path: 'relationships',
        href: (organisation: string) => `/organisations/${organisation}/relationships` as const,
      },
      documents: {
        path: 'documents',
        href: (organisation: string) => `/organisations/${organisation}/documents` as const,
      },
      notes: {
        path: 'notes',
        href: (organisation: string) => `/organisations/${organisation}/notes` as const,
      },
      audit: {
        path: 'audit',
        href: (organisation: string) => `/organisations/${organisation}/audit` as const,
      },
    },
  },
} as const;
