export const scenarios = {
  scenarios: {
    path: 'scenarios',
    href: (application?: string) => `/v2/applications/${application}/commercial/scenarios` as const,
    scenario: {
      path: ':scenario',
      href: (application?: string, scenario?: string) =>
        `/v2/applications/${application}/commercial/scenarios/${scenario}` as const,
      entity: {
        path: ':entity',
        href: (application?: string, scenario?: string, entity?: string) =>
          `/v2/applications/${application}/commercial/scenarios/${scenario}/${entity}` as const,
        facilities: {
          path: 'facilities',
          href: (application?: string, scenario?: string, entity?: string) =>
            `/v2/applications/${application}/commercial/scenarios/${scenario}/${entity}/facilities` as const,
          facility: {
            path: ':facility',
            href: (application: string, scenario: string, entity: string, facility: string) =>
              `/v2/applications/${application}/commercial/scenarios/${scenario}/${entity}/facilities/${facility}` as const,
          },
        },
      },
      create: {
        path: 'create',
        href: (application?: string, scenario?: string) =>
          `/v2/applications/${application}/commercial/scenarios/${scenario}/create` as const,
      },
    },
    noPrimaryEntity: {
      path: 'no-primary-entity',
      href: (application?: string) => `/v2/applications/${application}/commercial/scenarios/no-primary-entity` as const,
    },
  },
} as const;
