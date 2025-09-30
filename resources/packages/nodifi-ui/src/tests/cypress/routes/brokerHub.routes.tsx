import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../../../components';
import { BrokerHubProvider } from '../../../providers';
import { BrokerHubPage } from '../pages/BrokerHub/BrokerHub.page';
import { BrokerHubAssetFinancePage } from '../pages/BrokerHub/BrokerHubAssetFinance.page';
import { BrokerHubBrokerResourcesPage } from '../pages/BrokerHub/BrokerHubBrokerResources.page';
import { BrokerHubCommercialFinancePage } from '../pages/BrokerHub/BrokerHubCommercialFinance.page';
import { BrokerHubCommercialFinanceIndustryPage } from '../pages/BrokerHub/BrokerHubCommercialFinanceIndustry.page';
import { BrokerHubLenderResourcesPage } from '../pages/BrokerHub/BrokerHubLenderResources.page';
import { BrokerHubLenderResourcesSinglePage } from '../pages/BrokerHub/BrokerHubLenderResourcesSingle.page';

export const brokerHubRoutes = (): RouteObject[] => [
  {
    path: 'broker-hub',
    errorElement: <ErrorBoundary />,
    element: <BrokerHubProvider />,
    children: [
      {
        index: true,
        element: <BrokerHubPage />,
      },
      {
        path: 'lmg-asset-finance-knowledge',
        element: <BrokerHubAssetFinancePage />,
      },
      {
        path: 'lmg-commercial-finance-knowledge',
        children: [
          {
            index: true,
            element: <BrokerHubCommercialFinancePage />,
          },
          {
            path: 'lmg-commercial-finance-industry',
            children: [
              {
                index: true,
                element: <BrokerHubCommercialFinanceIndustryPage />,
              },
              {
                path: ':industry',
                element: <BrokerHubCommercialFinanceIndustryPage />,
              },
            ],
          },
        ],
      },
      {
        path: 'lender-resources',
        children: [
          {
            index: true,
            element: <BrokerHubLenderResourcesPage />,
          },
          {
            path: ':lender',
            element: <BrokerHubLenderResourcesSinglePage />,
          },
        ],
      },
      {
        path: 'broker-resources',
        element: <BrokerHubBrokerResourcesPage />,
      },
    ],
  },
];
