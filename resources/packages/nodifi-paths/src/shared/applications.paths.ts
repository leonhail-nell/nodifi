import { business } from './business.paths';
import { commercial } from './commercial.path';
import { individual } from './individual.paths';

export const applications = {
  applications: {
    path: 'applications',
    href: () => '/applications' as const,

    create: {
      path: 'create',
      href: () => '/applications/create' as const,
    },
    application: {
      path: 'v2/applications/:application',
      href: (application: string) => `/v2/applications/${application}` as const,

      ...individual,
      ...commercial,
      ...business,

      smsWidget: {
        path: 'sms-widget',
        href: (application: string) => `/v2/applications/${application}/sms-widget` as const,
      },

      loanDetails: {
        path: 'loan-details',
        href: (application?: string) => `/v2/applications/${application}/loan-details` as const,
      },
      servicing: {
        path: 'servicing',
        href: (application: string) => `/v2/applications/${application}/servicing` as const,
      },
      applicationDetails: {
        path: 'application',
        href: (application: string) => `/v2/applications/${application}/application` as const,
      },
      summary: {
        path: 'summary',
        href: (application: string) => `/v2/applications/${application}/summary` as const,

        enquiry: {
          path: 'enquiry',
          href: (application: string) => `/v2/applications/${application}/summary/enquiry` as const,
        },
        opportunity: {
          path: 'opportunity',
          href: (application: string) => `/v2/applications/${application}/summary/opportunity` as const,
        },
        deal: {
          path: 'deal',
          href: (application: string) => `/v2/applications/${application}/summary/deal` as const,
        },
      },
      documents: {
        path: 'documents',
        href: (application: string) => `/v2/applications/${application}/documents` as const,
        generate: {
          path: 'generate',
          href: (application: string) => `/v2/applications/${application}/documents/generate` as const,

          taxInvoiceRequest: {
            path: 'tax-invoice-request',
            href: (application: string) =>
              `/v2/applications/${application}/documents/generate/tax-invoice-request` as const,
          },
          brokerageOriginationFeeInvoice: {
            path: 'brokerage-origination-fee-invoice',
            href: (application: string) =>
              `/v2/applications/${application}/documents/generate/brokerage-origination-fee-invoice` as const,
          },
        },
      },
      amortisation: {
        path: 'amortisation',
        href: (application: string) => `/v2/applications/${application}/amortisation` as const,
      },
      apiSubmissions: {
        path: 'api-submissions',
        href: (application?: string) => `/v2/applications/${application}/api-submissions` as const,
      },
      entities: {
        path: 'entities',
        href: (application?: string) => `/v2/applications/${application}/entities` as const,

        structure: {
          path: ':structure',
          href: (application?: string, structure?: string) =>
            `/v2/applications/${application}/entities/${structure}` as const,

          node: {
            path: ':node',
            href: (application: string, structure: string, node: string) =>
              `/v2/applications/${application}/entities/${structure}/${node}` as const,

            details: {
              path: 'details',
              href: (application: string, structure: string, node: string) =>
                `/v2/applications/${application}/entities/${structure}/${node}/details` as const,
              business: {
                path: 'business',
                href: (application?: string, structure?: string, node?: string) =>
                  `/v2/applications/${application}/entities/${structure}/${node}/details/business` as const,
              },
              businessIndividual: {
                path: 'business-individual',
                href: (application?: string, structure?: string, node?: string) =>
                  `/v2/applications/${application}/entities/${structure}/${node}/details/business/business-individual` as const,
              },
              commercial: {
                path: 'commercial',
                href: (application?: string, structure?: string, node?: string) =>
                  `/v2/applications/${application}/entities/${structure}/${node}/details/commercial` as const,
              },
              CommercialIndividual: {
                path: 'commercial-individual',
                href: (application?: string, structure?: string, node?: string) =>
                  `/v2/applications/${application}/entities/${structure}/${node}/details/commercial-individual` as const,
              },
            },
          },
        },
      },
      feasibility: {
        path: 'feasibility',
        href: (application: string) => `/v2/applications/${application}/feasibility` as const,
      },
      creditPapers: {
        path: 'credit-papers',
        href: (application: string) => `/v2/applications/${application}/credit-papers` as const,
        create: {
          path: 'create',
          href: (application: string) => `/v2/applications/${application}/credit-papers/create` as const,
        },
      },
      primaryScenarioDetails: {
        path: 'primary-scenario-details',
        href: (application?: string) => `/v2/applications/${application}/primary-scenario-details` as const,
      },
      clientPortalConfiguration: {
        path: 'client-portal-configuration',
        href: (application: string) => `/v2/applications/${application}/client-portal-configuration` as const,
      },
      loanCalculator: {
        path: 'loan-calculator',
        href: (application: string) => `/v2/applications/${application}/loan-calculator` as const,
      },
      cpdd: {
        path: 'cpdd',
        href: (application: string) => `/v2/applications/${application}/cpdd` as const,
      },
      bid: {
        path: 'bid',
        href: (application: string) => `/v2/applications/${application}/bid` as const,
      },
      purchases: {
        path: 'purchases',
        href: (application: string) => `/v2/applications/${application}/purchases` as const,

        create: {
          path: 'create',
          href: (application: string) => `/v2/applications/${application}/purchases/create` as const,
        },
        security: {
          path: ':security',
          href: (application: string, security: string) =>
            `/v2/applications/${application}/purchases/${security}` as const,
        },
        policy: {
          path: 'policy',
          href: (application: string) => `/v2/applications/${application}/purchases/policy` as const,

          create: {
            path: 'create',
            href: (application: string) => `/v2/applications/${application}/purchases/policy/create` as const,
          },
          policy: {
            path: ':policy',
            href: (application: string, policy: string) =>
              `/v2/applications/${application}/purchases/policy/${policy}` as const,
          },
        },
      },
      quotes: {
        path: 'quotes',
        href: (application?: string) => `/v2/applications/${application}/quotes` as const,

        new: {
          path: 'new',
          href: (application: string) => `/v2/applications/${application}/quotes/new` as const,
        },
        quote: {
          path: ':quote',
          href: (application: string, quote: string) => `/v2/applications/${application}/quotes/${quote}` as const,
          loanCalculator: {
            path: 'loan-calculator',
            href: (application?: string, quote?: string) =>
              `/v2/applications/${application}/quotes/${quote}/loan-calculator` as const,
          },
          lenderComparison: {
            path: 'lender-comparison',
            href: (application?: string, quote?: string) =>
              `/v2/applications/${application}/quotes/${quote}/lender-comparison` as const,
          },
        },
      },
      submitToLender: {
        path: 'submit-to-lender',
        href: (application: string) => `/v2/applications/${application}/submit-to-lender` as const,
      },
      submissionAcknowledgements: {
        path: 'submission-acknowledgements',
        href: (application: string) => `/v2/applications/${application}/submission-acknowledgements` as const,
      },
      submitViaApi: {
        path: 'submit-via-api',
        href: (application?: string) => `/v2/applications/${application}/submit-via-api` as const,

        submission: {
          path: ':submission',
          href: (application: string, submission: string) =>
            `/v2/applications/${application}/submit-via-api/${submission}` as const,
        },
      },
      directIntegrations: {
        path: 'direct-integrations',
        href: (application: string) => `/v2/applications/${application}/direct-integrations` as const,

        validation: {
          path: 'validation',
          href: (application: string) => `/v2/applications/${application}/direct-integrations/validation` as const,
        },

        lenderSpecificData: {
          path: 'lender-specific-data',
          href: (application: string) =>
            `/v2/applications/${application}/direct-integrations/lender-specific-data` as const,
        },

        lenderSubmission: {
          path: 'lender-submission',
          href: (application: string) =>
            `/v2/applications/${application}/direct-integrations/lender-submission` as const,
        },
      },
      notes: {
        path: 'notes',
        href: (application: string) => `/v2/applications/${application}/notes` as const,
      },
      data: {
        path: 'data',
        href: (application: string) => `/v2/applications/${application}/data` as const,
      },
    },
  },
} as const;
