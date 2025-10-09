import { applications } from './paths/applications.paths';

export const paths = {
  home: {
    path: '/',
    href: () => '/',
  },
  dashboard: {
    path: 'dashboard',
    href: () => '/dashboard',

    referrals: {
      path: 'referrals',
      href: () => '/referrals',

      referral: {
        path: 'referrals/:referralId',
        href: (referralId: string) => `/dashboard/referrals/${referralId}`,
      },
    },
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
    href: () => '/two-factor-setup',
  },
  twoFactorRecoveryCodes: {
    path: 'two-factor-recovery-codes',
    href: () => '/two-factor-recovery-codes',
  },
  resetPassword: {
    path: 'reset-password/:token',
    href: (token: string, email: string) => `/reset-password/${token}?email=${encodeURIComponent(email)}`,
  },
  noReferralPartners: {
    path: 'no-referral-partners',
    href: () => '/no-referral-partners',
  },
  clientDocumentSigned: {
    path: 'client-document-signed',
    href: () => '/client-document-signed' as const,
  },
  newReferral: {
    path: 'new-referral',
    href: () => '/new-referral',
  },
  createCoPilot: {
    path: 'create-copilot',
    href: () => '/create-copilot',
  },
  myAccount: {
    path: 'my-account',
    href: () => '/my-account',
    twoFactorSetup: {
      path: 'two-factor-setup',
      href: () => '/my-account/two-factor-setup',
    },
  },
  marketplace: {
    path: 'marketplace',
    href: () => '/marketplace',

    agreementId: {
      path: ':id',
      href: (id: string) => `/marketplace/${id}`,

      agreement: {
        path: 'agreement',
        href: (id: string) => `/marketplace/${id}/agreement`,
      },
      executed: {
        path: 'executed',
        href: (id: string) => `/marketplace/${id}/executed`,
      },
    },
  },
  owned: {
    path: 'owned',
    href: () => '/owned',

    agreement: {
      path: ':id',
      href: (id: string) => `/owned/${id}`,

      update: {
        path: 'agreement-update',
        href: (id: string) => `/owned/${id}/agreement-update`,
      },
    },
    settings: {
      path: 'settings',
      href: () => `/owned/settings`,
    },
    profile: {
      path: 'profile',
      href: () => `/owned/profile`,
    },
    newReferral: {
      path: 'new-referral',
    },
    referrals: {
      path: 'referrals',
      href: () => '/owned/referrals',

      referral: {
        path: 'referrals/:referralId',
        href: (referralId: string) => `/owned/referrals/${referralId}`,
      },
    },
    availability: {
      path: 'availability',
      href: () => '/owned/availability',
    },
  },
  reportIncident: {
    path: 'report-incident',
    href: () => '/report-incident',
  },
  dataRequest: {
    path: 'data-request',
    href: () => '/data-request',
  },
  ...applications,
} as const;
