import { ErrorBoundary } from '@/components';
import { AddKeyContact, EditKeyContact, EnquiryIndex, FeasibilityIndex, PrimaryBorrower } from '@/pages';
import { NavigationProvider } from '@/providers/NavigationProvider';
import { creditPaperRoutes, discoveryRoutes, scenariosRoutes } from '@/routes';
import { HttpClientInterface } from '@/utils';
import { RouteObject } from 'react-router-dom';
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
      ...scenariosRoutes(),
      ...creditPaperRoutes(),
    ],
  },
];
