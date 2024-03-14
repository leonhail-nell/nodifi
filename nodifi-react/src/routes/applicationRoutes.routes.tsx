import {
  CreditPapersIndex,
  DiscoveryIndex,
  EnquiryIndex,
  FeasabilityIndex,
  KeyContactAdd,
  KeyContactEdit,
  PrimaryBorrower,
  ScenariosIndex,
} from '@/pages';
import { NavigationProvider } from '@/providers';

export const applicationRoutes = () => {
  return {
    routes: [
      {
        path: '/v2/applications/:application',
        element: <NavigationProvider />,
        children: [
          {
            path: 'enquiry',
            children: [
              {
                index: true,
                element: <EnquiryIndex />,
              },
              {
                path: 'key-contacts',
                children: [
                  {
                    path: 'create',
                    element: <KeyContactAdd />,
                  },
                  {
                    path: ':id/edit',
                    element: <KeyContactEdit />,
                  },
                ],
              },
              {
                path: 'primary-borrower',
                children: [
                  {
                    path: 'create',
                    element: <PrimaryBorrower />,
                  },
                  {
                    path: ':id/edit',
                    element: <PrimaryBorrower />,
                  },
                ],
              },
            ],
          },
          {
            path: 'discovery',
            children: [
              {
                index: true,
                element: <DiscoveryIndex />,
              },
            ],
          },
          {
            path: 'feasability',
            children: [
              {
                index: true,
                element: <FeasabilityIndex />,
              },
            ],
          },
          {
            path: 'scenarios',
            children: [
              {
                index: true,
                element: <ScenariosIndex />,
              },
            ],
          },
          {
            path: 'credit-papers',
            children: [
              {
                index: true,
                element: <CreditPapersIndex />,
              },
            ],
          },
        ],
      },
    ],
  };
};
