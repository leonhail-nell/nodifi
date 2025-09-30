import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../../../components';
import { updateDocumentTitle } from '../../../utils';
import { AddKeyContact } from '../pages/CommercialLending/Enquiry/AddKeyContact.page';
import { AddPrimaryEntity } from '../pages/CommercialLending/Enquiry/AddPrimaryEntity.page';
import { EditKeyContact } from '../pages/CommercialLending/Enquiry/EditKeyContact.page';
import { EnquiryIndex } from '../pages/CommercialLending/Enquiry/EnquiryIndex.page';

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
