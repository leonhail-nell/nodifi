import { ErrorBoundary, updateDocumentTitle } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { RouteObject } from 'react-router-dom';
import { paths } from './paths';

export const enquiryRoutes = (): RouteObject[] => [
  {
    path: paths.applications.application.commercial.enquiry.path,
    errorElement: <ErrorBoundary />,
    children: [
      {
        index: true,
        lazy: async () =>
          await import('@/pages/Applications/Application/Commercial/Enquiry/EnquiryIndex.page').then(convertModule()),
        loader: () => updateDocumentTitle('Credit Paper - Enquiry'),
      },
      {
        path: paths.applications.application.commercial.enquiry.keyContacts.path,
        children: [
          {
            path: paths.applications.application.commercial.enquiry.keyContacts.create.path,
            lazy: async () =>
              await import('@/pages/Applications/Application/Commercial/Enquiry/AddKeyContact.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.commercial.enquiry.keyContacts.edit.path,
            lazy: async () =>
              await import('@/pages/Applications/Application/Commercial/Enquiry/EditKeyContact.page').then(
                convertModule()
              ),
          },
        ],
      },
      {
        path: paths.applications.application.commercial.enquiry.primaryEntity.path,
        children: [
          {
            path: paths.applications.application.commercial.enquiry.primaryEntity.create.path,
            lazy: async () =>
              await import('@/pages/Applications/Application/Commercial/Enquiry/AddPrimaryEntity.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.commercial.enquiry.primaryEntity.edit.path,
            lazy: async () =>
              await import('@/pages/Applications/Application/Commercial/Enquiry/AddPrimaryEntity.page').then(
                convertModule()
              ),
          },
        ],
      },
    ],
  },
];
