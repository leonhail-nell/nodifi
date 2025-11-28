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
      {
        path: paths.applications.application.commercial.enquiry.primaryEntity.path,
        children: [
          {
            path: paths.applications.application.commercial.enquiry.primaryEntity.create.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Commercial/Enquiry/AddPrimaryEntity.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.commercial.enquiry.primaryEntity.edit.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Commercial/Enquiry/AddPrimaryEntity.page').then(
                convertModule()
              ),
          },
        ],
      },
      {
        path: paths.applications.application.commercial.enquiry.primaryIndividual.path,
        children: [
          {
            path: paths.applications.application.commercial.enquiry.primaryIndividual.create.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Commercial/Enquiry/CreateAndUpdatePrimaryIndividual.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.commercial.enquiry.primaryIndividual.edit.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/Commercial/Enquiry/CreateAndUpdatePrimaryIndividual.page').then(
                convertModule()
              ),
          },
        ],
      },
    ],
  },
];
