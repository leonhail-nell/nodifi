export const brokerHub = {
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
} as const;
