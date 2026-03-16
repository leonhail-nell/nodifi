import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { ErrorBoundary } from '@nodifi/ui';
import { convertModule, updateDocumentTitle } from '@nodifi/utils';
import { RouteObject } from 'react-router';

export const enquiryRoutes = (): RouteObject[] => [
  {
    path: paths.applications.application.commercial.enquiry.path,
    errorElement: <ErrorBoundary />,
    children: [
      {
        index: true,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/Commercial/Enquiry/EnquiryIndex.page').then(
            convertModule()
          ),
        loader: () => updateDocumentTitle('Credit Paper - Enquiry'),
      },
      {
        path: paths.applications.application.commercial.enquiry.keyContacts.path,
        children: [
          {
            path: paths.applications.application.commercial.enquiry.keyContacts.create.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Commercial/Enquiry/AddKeyContact.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.commercial.enquiry.keyContacts.edit.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Commercial/Enquiry/EditKeyContact.page').then(
                convertModule()
              ),
          },
        ],
      },
    ],
  },
];
