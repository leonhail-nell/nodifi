import { applications } from './paths/applications.paths';
import { brokerHub } from './paths/brokerHub.paths';
import { marketplace } from './paths/marketplace.paths';
import { quotes } from './paths/quotes.paths';
import { tools } from './paths/tools.paths';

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
  accountSettings: {
    path: 'account-settings',
    href: () => '/account-settings' as const,
    twoFactorSetup: {
      path: 'two-factor-setup',
      href: () => '/account-settings/two-factor-setup' as const,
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
  ...applications,
  ...marketplace,
  ...quotes,
  ...brokerHub,
  ...tools,
} as const;
