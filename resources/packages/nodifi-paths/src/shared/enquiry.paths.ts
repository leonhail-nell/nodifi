export const enquiry = {
  enquiry: {
    path: 'enquiry',
    href: (application?: string) => `/v2/applications/${application}/commercial/enquiry` as const,
    keyContacts: {
      path: 'key-contacts',
      href: (application: string) => `/v2/applications/${application}/commercial/key-contacts` as const,
      create: {
        path: 'create',
        href: (application: string) => `/v2/applications/${application}/commercial/key-contacts/create` as const,
      },
      edit: {
        path: ':id/edit',
        href: (application: string, id: string) =>
          `/v2/applications/${application}/commercial/key-contacts/${id}/edit` as const,
      },
    },
    primaryEntity: {
      path: 'primary-entity',
      href: (application: string) => `/v2/applications/${application}/commercial/primary-entity` as const,
      create: {
        path: 'create',
        href: (application: string) => `/v2/applications/${application}/commercial/primary-entity/create` as const,
      },
      edit: {
        path: ':id/edit',
        href: (application: string, id: string) =>
          `/v2/applications/${application}/commercial/primary-entity/${id}/edit` as const,
      },
    },
  },
} as const;
