import { crmLoader } from '@nodifi/loaders';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { BrokerHubProvider } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { RouteObject } from 'react-router-dom';

export const brokerHubRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    path: paths.brokerHub.path,
    element: <BrokerHubProvider />,
    children: [
      {
        index: true,
        lazy: async () => await import('@nodifi/pages/BrokerHub/BrokerHub.page').then(convertModule()),
      },
      {
        path: paths.brokerHub.lmgAssetFinanceKnowledge.path,
        lazy: async () => await import('@nodifi/pages/BrokerHub/AssetFinanceKnowledge.page').then(convertModule()),
      },
      {
        path: paths.brokerHub.lmgCommercialFinanceKnowledge.path,
        children: [
          {
            index: true,
            lazy: async () =>
              await import(
                '@nodifi/pages/BrokerHub/LmgCommercialFinanceKnowledge/CommercialFinanceKnowledge.page'
              ).then(convertModule()),
          },
          {
            path: paths.brokerHub.lmgCommercialFinanceKnowledge.lmgAssetFinanceKnowledgeIndustry.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import(
                    '@nodifi/pages/BrokerHub/LmgCommercialFinanceKnowledge/CommercialFinanceIndustryKnowledge.page'
                  ).then(convertModule()),
              },
              {
                path: paths.brokerHub.lmgCommercialFinanceKnowledge.lmgAssetFinanceKnowledgeIndustry.industry.path,
                lazy: async () =>
                  await import(
                    '@nodifi/pages/BrokerHub/LmgCommercialFinanceKnowledge/CommercialFinanceIndustryKnowledge.page'
                  ).then(convertModule()),
              },
            ],
          },
        ],
      },
      {
        id: paths.brokerHub.lenderResources.path,
        path: paths.brokerHub.lenderResources.path,
        loader: async () => await crmLoader({ queryClient }),
        children: [
          {
            index: true,
            lazy: async () => await import('@nodifi/pages/BrokerHub/LenderResources.page').then(convertModule()),
          },
          {
            path: paths.brokerHub.lenderResources.lender.path,
            lazy: async () => await import('@nodifi/pages/BrokerHub/LenderResourcesSingle.page').then(convertModule()),
          },
        ],
      },
      {
        path: paths.brokerHub.brokerResources.path,
        lazy: async () => await import('@nodifi/pages/BrokerHub/BrokerResources.page').then(convertModule()),
      },
    ],
  },
];
