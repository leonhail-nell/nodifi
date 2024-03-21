import {
  AddKeyContact,
  CreditPapersIndex,
  DiscoveryIndex,
  EditKeyContact,
  EnquiryIndex,
  FeasabilityIndex,
  PrimaryBorrower,
  ScenariosIndex,
} from '@/pages';
import { NavigationProvider } from '@/providers/NavigationProvider';

export const applicationRoutes = [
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
                element: <AddKeyContact />,
              },
              {
                path: ':id/edit',
                element: <EditKeyContact />,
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
];
