export const feasibility = {
  feasibility: {
    path: 'feasibility',
    href: (application?: string) => `/v2/applications/${application}/commercial/feasibility` as const,
    tools: {
      path: 'tools',
      href: (application?: string) => `/v2/applications/${application}/commercial/feasibility/tools` as const,
      toolType: {
        path: ':toolType',
        href: (application: string, toolType: string) =>
          `/v2/applications/${application}/commercial/feasibility/tools/${toolType}` as const,
        create: {
          path: 'create',
          href: (application?: string, toolType?: string) =>
            `/v2/applications/${application}/commercial/feasibility/tools/${toolType}/create` as const,
        },
        edit: {
          path: ':calculator/edit',
          href: (application: string, toolType: string, calculator: string) =>
            `/v2/applications/${application}/commercial/feasibility/tools/${toolType}/${calculator}/edit` as const,
        },
      },
    },
    noPrimaryEntity: {
      path: 'no-primary-entity',
      href: (application?: string) =>
        `/v2/applications/${application}/commercial/feasibility/no-primary-entity` as const,
    },
  },
} as const;
