import { ErrorBoundary } from '@/components';
import {
  AddKeyContact,
  CreditPapersIndex,
  EditKeyContact,
  EnquiryIndex,
  FeasibilityIndex,
  PrimaryBorrower,
  ScenariosIndex,
} from '@/pages';
import { NavigationProvider } from '@/providers/NavigationProvider';
import { HttpClientInterface } from '@/utils';
import { RouteObject } from 'react-router-dom';
import { discoveryRoutes } from './';
export const applicationRoutes = (client: HttpClientInterface): RouteObject[] => [
  {
    path: '/v2/applications/:application',
    element: <NavigationProvider />,
    ErrorBoundary: ErrorBoundary,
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
      ...discoveryRoutes(client),
      {
        path: 'feasibility',
        children: [
          {
            index: true,
            element: <FeasibilityIndex />,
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
