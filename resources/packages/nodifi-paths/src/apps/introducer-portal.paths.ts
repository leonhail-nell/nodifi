import { accountPaths } from '../shared/account.paths';
import { authPaths } from '../shared/auth.paths';
import { createPaths } from '../types';

export const introducerPortalPaths = createPaths({
  home: {
    path: '/',
    href: () => '/' as const,
  },
  dashboard: {
    path: 'dashboard',
    href: () => '/dashboard' as const,
    referralId: {
      path: 'referrals/:referralId',
      href: (referralId: string) => `/dashboard/referrals/${referralId}` as const,
    },
  },
  newReferral: {
    path: 'new-referral',
    href: () => '/new-referral' as const,
  },
  applications: {
    path: 'applications',
    href: () => `/applications` as const,
    application: {
      path: ':applicationId',
      href: (applicationId: string) => `/applications/${applicationId}` as const,
      individual: {
        path: 'individual',
        people: {
          path: 'people',
          person: {
            path: ':personId',
            href: (applicationId: string, personId: string) =>
              `/applications/${applicationId}/individual/people/${personId}` as const,
          },
          create: {
            path: 'create',
            href: (applicationId: string) => `/applications/${applicationId}/individual/people/create` as const,
          },
        },
        income: {
          path: 'income',
          person: {
            path: ':personId',
            href: (applicationId: string, personId: string) =>
              `/applications/${applicationId}/individual/income/${personId}` as const,
          },
        },
        assetsAndLiabilities: {
          path: 'assets-and-liabilities',
          household: {
            path: 'household',
            href: (applicationId: string) =>
              `/applications/${applicationId}/individual/assets-and-liabilities/household` as const,
          },
        },
        expenses: {
          path: 'expenses',
          href: (applicationId: string) => `/applications/${applicationId}/individual/expenses` as const,
        },
      },
    },
  },
  ...authPaths,
  ...accountPaths,
} as const);

export type IntroducerPortalPaths = typeof introducerPortalPaths;
