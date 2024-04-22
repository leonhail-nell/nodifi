import { AddKeyContact, EditKeyContact, EnquiryIndex, PrimaryBorrower } from '@/pages';
import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '..';

export const enquiryRoutes = (): RouteObject[] => {
  return [
    {
      path: 'enquiry',
      ErrorBoundary: ErrorBoundary,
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
  ];
};
