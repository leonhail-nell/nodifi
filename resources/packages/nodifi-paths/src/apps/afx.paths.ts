import { accountPaths } from '../shared/account.paths';
import { applications } from '../shared/applications.paths';
import { authPaths } from '../shared/auth.paths';
import { marketplace } from '../shared/marketplace.paths';
import { createPaths } from '../types';

export const afxPaths = createPaths({
  home: {
    path: '/',
    href: () => '/' as const,
  },
  dashboard: {
    path: 'dashboard',
    href: () => '/dashboard' as const,
    referrals: {
      path: 'referrals',
      href: () => '/referrals' as const,
      referral: {
        path: 'referrals/:referralId',
        href: (referralId: string) => `/dashboard/referrals/${referralId}` as const,
      },
    },
  },
  noReferralPartners: {
    path: 'no-referral-partners',
    href: () => '/no-referral-partners' as const,
  },
  clientDocumentSigned: {
    path: 'client-document-signed',
    href: () => '/client-document-signed' as const,
  },
  newReferral: {
    path: 'new-referral',
    href: () => '/new-referral' as const,
  },
  createCoPilot: {
    path: 'create-copilot',
    href: () => '/create-copilot' as const,
  },
  myAccount: {
    path: 'my-account',
    href: () => '/my-account' as const,
    twoFactorSetup: {
      path: 'two-factor-setup',
      href: () => '/my-account/two-factor-setup' as const,
    },
  },
  // marketplace: {
  //   path: 'marketplace',
  //   href: () => '/marketplace' as const,
  //   agreementId: {
  //     path: ':id',
  //     href: (id: string) => `/marketplace/${id}` as const,
  //     agreement: {
  //       path: 'agreement',
  //       href: (id: string) => `/marketplace/${id}/agreement` as const,
  //     },
  //     executed: {
  //       path: 'executed',
  //       href: (id: string) => `/marketplace/${id}/executed` as const,
  //     },
  //   },
  // },
  owned: {
    path: 'owned',
    href: () => '/owned' as const,
    agreement: {
      path: ':id',
      href: (id: string) => `/owned/${id}` as const,
      update: {
        path: 'agreement-update',
        href: (id: string) => `/owned/${id}/agreement-update` as const,
      },
    },
    settings: {
      path: 'settings',
      href: () => `/owned/settings` as const,
    },
    profile: {
      path: 'profile',
      href: () => `/owned/profile` as const,
    },
    newReferral: {
      path: 'new-referral',
      href: () => '/owned/new-referral' as const,
    },
    referrals: {
      path: 'referrals',
      href: () => '/owned/referrals' as const,
      referral: {
        path: 'referrals/:referralId',
        href: (referralId: string) => `/owned/referrals/${referralId}` as const,
      },
    },
    availability: {
      path: 'availability',
      href: () => '/owned/availability' as const,
    },
  },
  reportIncident: {
    path: 'report-incident',
    href: () => '/report-incident' as const,
  },
  dataRequest: {
    path: 'data-request',
    href: () => '/data-request' as const,
  },
  ...applications,
  ...authPaths,
  ...accountPaths,
  ...marketplace,
} as const);

export type AfxPaths = typeof afxPaths;
