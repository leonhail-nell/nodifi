import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../components';
import {
  BrokerHubAssetFinancePage,
  BrokerHubBrokerResourcesPage,
  BrokerHubCommercialFinanceIndustryPage,
  BrokerHubCommercialFinancePage,
  BrokerHubLenderResourcesPage,
  BrokerHubLenderResourcesSinglePage,
  BrokerHubPage,
} from '../pages';
import { BrokerHubProvider } from '../providers';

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
