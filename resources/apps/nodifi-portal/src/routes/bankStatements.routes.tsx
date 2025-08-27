import { ClientExperienceLayout } from '@/components/Layout/ClientExperienceLayout.component';
import { clientApi } from '@nodifi/client-api';
import { BankStatementErrorBoundary, QueryKeys } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { RouteObject } from 'react-router-dom';
import { paths } from './paths';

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
            queryKey: QueryKeys.bankStatements.details(params.hashId),
            queryFn: () => clientApi.get(`bank-statements/${params.hashId}/details`),
          }),
        children: [
          {
            index: true,
            lazy: async () =>
              await import('@/pages/BankStatementRequests/ViewBankStatementRequest.page').then(convertModule()),
          },
        ],
      },
    ],
  },
];
