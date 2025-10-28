export const marketplace = {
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
        href: (id?: string) => `/marketplace/owned/${id}` as const,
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
} as const;
