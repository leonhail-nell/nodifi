import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../components';
import { AddKeyContact, AddPrimaryEntity, EditKeyContact, EnquiryIndex } from '../pages';
import { updateDocumentTitle } from '../utils';

export const enquiryRoutes = (): RouteObject[] => {
  return [
    {
      path: 'enquiry',
      errorElement: <ErrorBoundary />,
      children: [
        {
          index: true,
          element: <EnquiryIndex />,
          loader: () => updateDocumentTitle('Credit Paper - Enquiry'),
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
          path: 'primary-entity',
          children: [
            {
              path: 'create',
              element: <AddPrimaryEntity />,
            },
            {
              path: ':id/edit',
              element: <AddPrimaryEntity />,
            },
          ],
        },
      ],
    },
  ];
};
