export const individuals = {
  individuals: {
    path: 'individuals',
    href: () => '/individuals' as const,
    create: {
      path: 'create',
      href: () => '/individuals/create' as const,
    },
    individual: {
      path: ':individual',
      href: (individual: string) => `/individuals/${individual}` as const,
      edit: {
        path: 'edit',
        href: (individual: string) => `/individuals/${individual}/edit` as const,
      },
      duplicates: {
        path: 'duplicates',
        href: (individual?: string) => `/individuals/${individual}/duplicates` as const,
      },
      home: {
        path: 'home',
        href: (individual?: string) => `/individuals/${individual}/home` as const,
      },
      applications: {
        path: 'applications',
        href: (individual?: string) => `/individuals/${individual}/applications` as const,
      },
      relatedApplications: {
        path: 'related-applications',
        href: (individual?: string) => `/individuals/${individual}/related-applications` as const,
      },
      introducer: {
        path: 'introducer',
        href: (individual: string) => `/individuals/${individual}/introducer` as const,

        introducer: {
          path: ':introducer',
          href: (individual?: string, introducer?: string) =>
            `/individuals/${individual}/introducer/${introducer}` as const,

          applications: {
            path: 'applications',
            href: (individual?: string, introducer?: string) =>
              `/individuals/${individual}/introducer/${introducer}/applications` as const,
          },

          edit: {
            path: 'edit',
            href: (individual: string, introducer: string) =>
              `/individuals/${individual}/introducer/${introducer}/edit` as const,
          },
        },
      },
      relationships: {
        path: 'relationships',
        href: (individual: string) => `/individuals/${individual}/relationships` as const,
      },
      documents: {
        path: 'documents',
        href: (individual: string) => `/individuals/${individual}/documents` as const,
      },
      notes: {
        path: 'notes',
        href: (individual: string) => `/individuals/${individual}/notes` as const,
      },
      marketing: {
        path: 'marketing',
        href: (individual: string) => `/individuals/${individual}/marketing` as const,
      },
      audit: {
        path: 'audit',
        href: (individual: string) => `/individuals/${individual}/audit` as const,
      },
    },
  },
} as const;
