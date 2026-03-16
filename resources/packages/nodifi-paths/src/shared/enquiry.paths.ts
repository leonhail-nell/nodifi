export const enquiry = {
  enquiry: {
    path: 'enquiry',
    href: (application?: string) => `/applications/${application}/commercial/enquiry` as const,
    keyContacts: {
      path: 'key-contacts',
      href: (application: string) => `/applications/${application}/commercial/enquiry/key-contacts` as const,
      create: {
        path: 'create',
        href: (application: string) => `/applications/${application}/commercial/enquiry/key-contacts/create` as const,
      },
      edit: {
        path: ':id/edit',
        href: (application: string, id: string) =>
          `/applications/${application}/commercial/enquiry/key-contacts/${id}/edit` as const,
      },
    },
  },
} as const;
