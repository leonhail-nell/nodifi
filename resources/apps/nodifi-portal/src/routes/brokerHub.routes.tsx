import { BrokerHubProvider } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { RouteObject } from 'react-router-dom';
import { paths } from './paths';

export const brokerHubRoutes = (): RouteObject[] => [
  {
    path: paths.brokerHub.path,
    element: <BrokerHubProvider />,
    children: [
      {
        index: true,
        lazy: async () => await import('@/pages/BrokerHub/BrokerHub.page').then(convertModule()),
      },
      {
        path: paths.brokerHub.lmgAssetFinanceKnowledge.path,
        lazy: async () => await import('@/pages/BrokerHub/AssetFinanceKnowledge.page').then(convertModule()),
      },
      {
        path: paths.brokerHub.lmgCommercialFinanceKnowledge.path,
        children: [
          {
            index: true,
            lazy: async () =>
              await import('@/pages/BrokerHub/LmgCommercialFinanceKnowledge/CommercialFinanceKnowledge.page').then(
                convertModule()
              ),
          },
          {
            path: paths.brokerHub.lmgCommercialFinanceKnowledge.lmgAssetFinanceKnowledgeIndustry.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import(
                    '@/pages/BrokerHub/LmgCommercialFinanceKnowledge/CommercialFinanceIndustryKnowledge.page'
                  ).then(convertModule()),
              },
              {
                path: paths.brokerHub.lmgCommercialFinanceKnowledge.lmgAssetFinanceKnowledgeIndustry.industry.path,
                lazy: async () =>
                  await import(
                    '@/pages/BrokerHub/LmgCommercialFinanceKnowledge/CommercialFinanceIndustryKnowledge.page'
                  ).then(convertModule()),
              },
            ],
          },
        ],
      },
      {
        path: paths.brokerHub.lenderResources.path,
        children: [
          {
            index: true,
            lazy: async () => await import('@/pages/BrokerHub/LenderResources.page').then(convertModule()),
          },
          {
            path: paths.brokerHub.lenderResources.lender.path,
            lazy: async () => await import('@/pages/BrokerHub/LenderResourcesSingle.page').then(convertModule()),
          },
        ],
      },
      {
        path: paths.brokerHub.brokerResources.path,
        lazy: async () => await import('@/pages/BrokerHub/BrokerResources.page').then(convertModule()),
      },
    ],
  },
];
