import { ClientExperienceLayout } from '@/components/Layout/ClientExperienceLayout.component';
import { clientApi } from '@nodifi/client-api';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { BankStatementErrorBoundary } from '@nodifi/ui';
import { convertModule, queryKeys } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { RouteObject } from 'react-router-dom';

export const bankStatementsRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    path: paths.bankStatements.path,
    children: [
      {
        path: paths.bankStatements.request.path,
        element: <ClientExperienceLayout />,
        errorElement: <BankStatementErrorBoundary />,
        loader: async ({ params }) =>
          queryClient.fetchQuery({
            queryKey: queryKeys.bankStatements.details(params.hashId),
            queryFn: () => clientApi.get(`bank-statements/${params.hashId}/details`),
          }),
        children: [
          {
            index: true,
            lazy: async () =>
              await import('@nodifi/pages/BankStatementRequests/ViewBankStatementRequest.page').then(convertModule()),
          },
        ],
      },
    ],
  },
];
