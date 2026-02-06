import { DirectIntegrationsLayout } from '@/components/Layout/DirectIntegrationsLayout.component';
import { clientApi } from '@nodifi/client-api';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { convertModule, queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { HttpStatusCode } from 'axios';
import { redirect, RouteObject } from 'react-router';

export const directIntegrationsRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    path: paths.applications.application.directIntegrations.path,
    children: [
      {
        index: true,
        loader: ({ params }) => {
          if (!params.application) {
            throw new Response('Not Found', {
              status: HttpStatusCode.NotFound,
            });
          }
          return redirect(paths.applications.application.directIntegrations.validation.href(params.application));
        },
      },
      {
        element: <DirectIntegrationsLayout />,
        loader: async ({ params }) => {
          if (!params.application) {
            throw new Response('Not Found', {
              status: HttpStatusCode.NotFound,
            });
          }

          const applicationData = await queryClient.fetchQuery<App.Data.Applications.ApplicationData>({
            queryKey: queryKeys.applications.details(params.application),
            queryFn: () => clientApi.get(`applications/${params.application}`),
          });

          if (!applicationData.isDirectSubmissionSupported) {
            throw new Response('Not Found', {
              status: HttpStatusCode.NotFound,
            });
          }

          return null;
        },
        children: [
          {
            path: paths.applications.application.directIntegrations.validation.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/DirectIntegrations/Validation.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.directIntegrations.lenderSpecificData.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/DirectIntegrations/LenderSpecificData.page').then(
                convertModule()
              ),
          },
          {
            path: paths.applications.application.directIntegrations.lenderSubmission.path,
            lazy: async () =>
              await import('@nodifi/pages/Applications/Application/DirectIntegrations/LenderSubmission.page').then(
                convertModule()
              ),
          },
        ],
      },
    ],
  },
];
