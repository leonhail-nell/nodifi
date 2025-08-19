export const paths = {
  home: {
    path: '/',
    href: () => '/',
  },
  login: {
    path: 'login',
    href: () => '/login',
  },
  forgotPassword: {
    path: 'forgot-password',
    href: () => '/forgot-password',
  },
  twoFactorAuthentication: {
    path: 'two-factor-authentication',
    href: () => '/two-factor-authentication',
  },
  twoFactorRecovery: {
    path: 'two-factor-recovery',
    href: () => '/two-factor-recovery',
  },
  twoFactorSetup: {
    path: 'two-factor-setup',
    href: () => '/two-factor-setup' as const,
  },
  twoFactorRecoveryCodes: {
    path: 'two-factor-recovery-codes',
    href: () => '/two-factor-recovery-codes' as const,
  },
  resetPassword: {
    path: 'reset-password/:token',
    href: (token: string, email: string) => `/reset-password/${token}?email=${encodeURIComponent(email)}` as const,
  },
  accountSetup: {
    path: 'account-setup/:token',
    href: (token: string, email: string) => `/account-setup/${token}?email=${encodeURIComponent(email)}` as const,
  },
  equifax: {
    path: 'equifax',
    href: () => '/equifax' as const,
  },
  marketplace: {
    path: 'marketplace',
    href: () => '/marketplace' as const,
    referralHub: {
      path: ':id',
      href: (id: string) => `/marketplace/${id}` as const,
      agreement: {
        path: 'agreement',
        href: (id: string) => `/marketplace/${id}/agreement` as const,
      },
      executed: {
        path: 'executed',
        href: (id: string) => `/marketplace/${id}/executed` as const,
      },
    },
    owned: {
      path: 'owned',
      href: () => '/marketplace/owned' as const,
      agreement: {
        path: ':id',
        href: (id: string) => `/marketplace/owned/${id}` as const,
      },
      agreementUpdate: {
        path: ':id/agreement-update',
        href: (id: string) => `/marketplace/owned/${id}/agreement-update` as const,
      },
      settings: {
        path: 'settings',
        href: () => '/marketplace/owned/settings' as const,
      },
      editProfile: {
        path: 'profile',
        href: () => '/marketplace/owned/profile' as const,
      },
      createReferral: {
        path: 'create-referral',
        href: () => '/marketplace/owned/create-referral' as const,
      },
      referrals: {
        path: 'referrals',
        href: () => '/marketplace/owned/referrals' as const,
        referral: {
          path: ':referralId',
          href: (referralId: string) => `/marketplace/owned/referrals/${referralId}` as const,
        },
      },
      availability: {
        path: 'availability',
        href: () => '/marketplace/owned/availability' as const,
      },
    },
  },
  accountSettings: {
    path: 'account-settings',
    href: () => '/account-settings' as const,
    twoFactorSetup: {
      path: 'two-factor-setup',
      href: () => '/account-settings/two-factor-setup' as const,
    },
  },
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

      loanDetails: {
        path: 'loan-details',
        href: (application: string) => `/v2/applications/${application}/loan-details` as const,
      },
      servicing: {
        path: 'servicing',
        href: (application: string) => `/v2/applications/${application}/servicing` as const,
      },
      applicationDetails: {
        path: 'application',
        href: (application: string) => `/v2/applications/${application}/application` as const,
      },
      documents: {
        path: 'documents',
        href: (application: string) => `/v2/applications/${application}/documents` as const,
      },

      amortisation: {
        path: 'amortisation',
        href: (application: string) => `/v2/applications/${application}/amortisation` as const,
      },
      apiSubmissions: {
        path: 'api-submissions',
        href: (application: string) => `/v2/applications/${application}/api-submissions` as const,
      },
      entities: {
        path: 'entities',
        href: (application: string) => `/v2/applications/${application}/entities` as const,

        structure: {
          path: ':structure',
          href: (application: string, structure: string) =>
            `/v2/applications/${application}/entities/${structure}` as const,

          node: {
            path: ':node',
            href: (application: string, structure: string, node: string) =>
              `/v2/applications/${application}/entities/${structure}/${node}` as const,

            details: {
              path: 'details',
              href: (application: string, structure: string, node: string) =>
                `/v2/applications/${application}/entities/${structure}/${node}/details` as const,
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
        href: (application: string) => `/v2/applications/${application}/primary-scenario-details` as const,
      },
      ClientPortalConfiguration: {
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
      generateDocuments: {
        path: 'generate-documents',
        href: (application: string) => `/v2/applications/${application}/generate-documents` as const,

        taxInvoiceRequest: {
          path: 'tax-invoice-request',
          href: (application: string) =>
            `/v2/applications/${application}/generate-documents/tax-invoice-request` as const,
        },
        brokerageOriginationFeeInvoice: {
          path: 'brokerage-origination-fee-invoice',
          href: (application: string) =>
            `/v2/applications/${application}/generate-documents/brokerage-origination-fee-invoice` as const,
        },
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
        href: (application: string) => `/v2/applications/${application}/quotes` as const,

        new: {
          path: 'new',
          href: (application: string) => `/v2/applications/${application}/quotes/new` as const,
        },
        quote: {
          path: ':quote',
          href: (application: string, quote: string) => `/v2/applications/${application}/quotes/${quote}` as const,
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
        href: (application: string) => `/v2/applications/${application}/submit-via-api` as const,

        submission: {
          path: ':submission',
          href: (application: string, submission: string) =>
            `/v2/applications/${application}/submit-via-api/${submission}` as const,
        },
      },
    },
  },
  creditPaper: {
    path: 'credit-paper',
    href: (application: string) => `/v2/applications/${application}/credit-paper` as const,

    create: {
      path: 'create',
      href: (application: string) => `/v2/applications/${application}/credit-paper/create` as const,
    },
  },
  commercialLendingCreditPaper: {
    path: 'credit-paper',
    href: () => '/credit-paper' as const,
    create: {
      path: 'create',
      href: () => 'credit-paper/create' as const,
    },
  },
  afxReferrals: {
    path: 'afx-referrals',
    href: () => '/afx-referrals' as const,

    referrals: {
      path: 'referrals',
      href: () => '/referrals' as const,

      referral: {
        path: 'referrals/:referralId',
        href: (referralId: string) => `/afx-referrals/referrals/${referralId}` as const,
      },
    },
  },
  newReferral: {
    path: 'new-referral',
    href: () => '/new-referral' as const,

    create: {
      path: 'create',
      href: () => '/new-referral/create' as const,
    },

    wizard: {
      path: 'wizard',
      href: () => '/new-referral/wizard' as const,
    },
  },
  quotes: {
    path: 'quotes',
    href: () => '/quotes' as const,

    create: {
      path: 'create',
      href: () => '/quotes/create' as const,
    },
    addQuote: {
      path: 'add-quote',
      href: () => '/quotes/add-quote' as const,
    },
    wizard: {
      path: 'wizard',
      href: () => '/quotes/wizard' as const,
    },
    createTemplate: {
      path: 'create/template',
      href: () => '/quotes/create/template' as const,
    },
    loanCalculators: {
      path: 'loan-calculators',
      href: () => '/quotes/loan-calculators' as const,

      calculator: {
        path: ':id',
        href: (id: string) => `/quotes/loan-calculators/${id}` as const,
      },
    },

    quote: {
      path: ':id',
      href: (id: string) => `/quotes/${id}` as const,

      edit: {
        path: 'edit',
        href: (id: string) => `/quotes/${id}/edit` as const,
      },
    },
  },
  brokerHub: {
    path: 'broker-hub',
    href: () => '/broker-hub' as const,

    lmgAssetFinanceKnowledge: {
      path: 'lmg-asset-finance-knowledge',
      href: () => '/broker-hub/lmg-asset-finance-knowledge' as const,
    },
    lmgCommercialFinanceKnowledge: {
      path: 'lmg-commercial-finance-knowledge',
      href: () => '/broker-hub/lmg-commercial-finance-knowledge' as const,

      lmgAssetFinanceKnowledgeIndustry: {
        path: 'lmg-commercial-finance-industry',
        href: () => '/broker-hub/lmg-commercial-finance-knowledge/lmg-commercial-finance-industry' as const,

        industry: {
          path: ':industry',
          href: (industry: string) => `/broker-hub/lmg-commercial-finance-knowledge/${industry}` as const,
        },
      },
    },
    lenderResources: {
      path: 'lender-resources',
      href: () => '/broker-hub/lender-resources' as const,

      lender: {
        path: ':lender',
        href: (lender: string) => `/broker-hub/lender-resources/${lender}` as const,
      },
    },
    brokerResources: {
      path: 'broker-resources',
      href: () => '/broker-hub/broker-resources' as const,
    },
  },
  tools: {
    path: 'tools',
    href: () => '/tools' as const,

    glassGuide: {
      path: 'glass-guide',
      href: () => '/tools/glass-guide' as const,
    },
    abnLookup: {
      path: 'abr/search/abn',
      href: () => '/tools/abr/search/abn' as const,
    },
    servicingCalculator: {
      path: 'servicing-calculator',
      href: () => '/tools/servicing-calculator' as const,
    },
    ytdPayCalculator: {
      path: 'ytd-calculator',
      href: () => '/tools/ytd-calculator' as const,
    },
    propertyDevelopmentFundingWorksheet: {
      path: 'property-development-funding-worksheet',
      href: () => '/tools/property-development-funding-worksheet' as const,
    },
    weightedAverageLeaseExpiry: {
      path: 'weighted-average-lease-expiry',
      href: () => '/tools/weighted-average-lease-expiry' as const,
    },
    statementOfPosition: {
      path: 'statement-of-position',
      href: () => '/tools/statement-of-position' as const,
    },
    basCalculator: {
      path: 'bas-calculator',
      href: () => '/tools/bas-calculator' as const,
    },
    equifax: {
      path: 'equifax',
      href: () => '/tools/equifax' as const,

      scoreSeeker: {
        path: 'score-seeker',
        href: () => '/tools/equifax/score-seeker' as const,
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/score-seeker/${id}` as const,
        },
        edit: {
          path: 'edit',
          href: '/tools/equifax/score-seeker/edit' as const,
        },
      },
      apply: {
        path: 'apply',
        href: () => '/tools/equifax/apply' as const,
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/apply/${id}` as const,
        },
        edit: {
          path: 'edit',
          href: '/tools/equifax/apply/edit' as const,
        },
      },
      commercialApply: {
        path: 'commercial-apply',
        href: () => '/tools/equifax/commercial-apply' as const,
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/commercial-apply/${id}` as const,
        },
        edit: {
          path: 'edit',
          href: '/tools/equifax/commercial-apply/edit' as const,
        },
      },
      ppsr: {
        path: 'ppsr',
        href: () => '/tools/equifax/ppsr' as const,
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/ppsr/${id}` as const,
        },
        edit: {
          path: 'edit',
          href: '/tools/equifax/ppsr/edit' as const,
        },
      },
      beneficialOwner: {
        path: 'beneficial-owner',
        href: () => '/tools/equifax/beneficial-owner' as const,
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/beneficial-owner/${id}` as const,
        },
        edit: {
          path: 'edit',
          href: '/tools/equifax/beneficial-owner/edit' as const,
        },
      },
      companyFileCurrent: {
        path: 'company-file-current',
        href: () => '/tools/equifax/company-file-current' as const,
        report: {
          path: ':id',
          href: (id: string) => `/tools/equifax/company-file-current/${id}` as const,
        },
        edit: {
          path: 'edit',
          href: '/tools/equifax/company-file-current/edit' as const,
        },
      },
    },
  },
  systemManagement: {
    path: 'system-management',
    href: () => '/system-management' as const,
    integrations: {
      path: 'integrations',
      href: () => '/system-management/integrations' as const,
    },
    groupSettings: {
      path: 'group-settings',
      href: () => '/system-management/group-settings' as const,
    },
  },
  insights: {
    chat: {
      path: 'chat',
      href: () => '/insights/chat' as const,
    },
  },
  reportIncident: {
    path: 'report-incident',
    href: () => '/system-management/report-incident' as const,
  },
  documentCollection: {
    path: 'document-collection',

    request: {
      path: ':hashId',
      href: (hashId: string) => `/document-collection/${hashId}` as const,

      subjects: {
        path: 'subjects/:subject/:documentType',
        href: (hashId: string, subject: string, documentType: string) =>
          `/document-collection/${hashId}/subjects/${subject}/${documentType} ` as const,
      },
    },
  },
  bankStatements: {
    path: 'bank-statement-requests',

    request: {
      path: ':hashId',
      href: (hashId: string) => `/bank-statement-requests/${hashId}`,
    },
  },
} as const;
