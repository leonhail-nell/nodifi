import { accountPaths } from '../shared/account.paths';
import { applications } from '../shared/applications.paths';
import { authPaths } from '../shared/auth.paths';
import { brokerHub } from '../shared/brokerHub.paths';
import { groups } from '../shared/groups.paths';
import { individuals } from '../shared/individuals.paths';
import { marketplace } from '../shared/marketplace.paths';
import { organisations } from '../shared/organisations.paths';
import { quotes } from '../shared/quotes.paths';
import { systemManagement } from '../shared/systemManagement.paths';
import { tools } from '../shared/tools.paths';
import { createPaths } from '../types';

export const nodifiPortalPaths = createPaths({
  home: {
    path: '/',
    href: () => '/' as const,
  },
  equifax: {
    path: 'equifax',
    href: () => '/equifax' as const,
  },
  creditPaper: {
    path: 'credit-paper',
    href: (application: string) => `/applications/${application}/credit-paper` as const,

    create: {
      path: 'create',
      href: (application: string) => `/applications/${application}/credit-paper/create` as const,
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
  embedUnauthenticated: {
    path: 'embed-unauthenticated',
    href: () => '/embed-unauthenticated' as const,
  },
  clientDocumentSigned: {
    path: 'client-document-signed',
    href: () => '/client-document-signed' as const,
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

    privateIntroducer: {
      path: 'private-introducer',
      href: () => '/new-referral/private-introducer' as const,
    },
  },
  reportIncident: {
    path: 'report-incident',
    href: () => '/system-management/report-incident' as const,
  },
  documentCollection: {
    path: 'document-collection',
    href: () => '/document-collection' as const,

    request: {
      path: ':hashId',
      href: (hashId: string) => `/document-collection/${hashId}` as const,
    },
  },
  bankStatements: {
    path: 'bank-statements',
    href: () => '/bank-statements' as const,

    request: {
      path: ':hashId',
      href: (hashId: string) => `/bank-statements/${hashId}` as const,
    },
  },
  businessDashboard: {
    path: 'business-dashboard',
    href: () => '/business-dashboard' as const,
    pipelineSettlements: {
      path: 'pipeline-settlements',
      href: () => `/business-dashboard/pipeline-settlements` as const,
    },
  },
  interactions: {
    path: 'interactions/console',
    href: () => '/interactions/console' as const,
  },
  knowledge: {
    path: 'knowledge',
    href: () => '/knowledge' as const,
  },
  ...authPaths,
  ...accountPaths,
  ...applications,
  ...individuals,
  ...organisations,
  ...groups,
  ...marketplace,
  ...quotes,
  ...brokerHub,
  ...systemManagement,
  ...tools,
} as const);

export type NodifiPortalPaths = typeof nodifiPortalPaths;
