import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { RouteObject } from 'react-router-dom';
import { documentCollectionLoader } from './loaders/documentCollectionLoader.loader';
import { paths } from './paths';

export const documentCollectionRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    path: paths.documentCollection.path,
    children: [
      {
        path: paths.documentCollection.request.path,
        loader: ({ params }) => documentCollectionLoader({ params, queryClient }),
        lazy: async () =>
          await import('@/pages/DocumentCollection/ViewDocumentCollectionRequest.page').then(convertModule()),
        children: [
          {
            path: paths.documentCollection.request.subjects.path,
            lazy: async () =>
              await import('@/pages/DocumentCollection/ViewDocumentCollectionUpload.page').then(convertModule()),
          },
        ],
      },
    ],
  },
];
