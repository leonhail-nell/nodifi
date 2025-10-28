import { DocumentCollectionErrorBoundary } from '@/components/DocumentCollectionErrorBoundary.component';
import { ClientExperienceLayout } from '@/components/Layout/ClientExperienceLayout.component';
import { clientApi } from '@nodifi/client-api';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { convertModule, queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { HttpStatusCode } from 'axios';
import { RouteObject } from 'react-router-dom';

export const documentCollectionRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    path: paths.documentCollection.path,
    children: [
      {
        index: true,
        loader: () => {
          throw new Response('Not Found', {
            status: HttpStatusCode.NotFound,
          });
        },
        errorElement: <DocumentCollectionErrorBoundary />,
      },
      {
        path: paths.documentCollection.request.path,
        element: <ClientExperienceLayout />,
        errorElement: <DocumentCollectionErrorBoundary />,
        loader: async ({ params }) =>
          queryClient.fetchQuery({
            queryKey: queryKeys.documentCollection.details(params.hashId),
            queryFn: () => clientApi.get(`document-collection/${params.hashId}/details`),
          }),
        children: [
          {
            index: true,
            lazy: async () =>
              await import('@nodifi/pages/DocumentCollection/ViewDocumentCollectionRequest.page').then(convertModule()),
          },
        ],
      },
    ],
  },
];
