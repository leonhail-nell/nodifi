import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../components';
import {
  AbnLookupPage,
  BASCalculator,
  GlassGuidePage,
  MyCRMTools,
  PropertyDevelopmentFundingWorksheet,
  ServiceabilityCalculator,
  StatementOfPosition,
  WeightedAverageLeaseExpiry,
  YTDPayCalculator,
} from '../pages';
import { equifaxRoutes } from './equifax.routes';
import { quotesRoutes } from './quotes.routes';

export const nodifiToolsRoutes = (): RouteObject[] => [
  {
    errorElement: <ErrorBoundary />,
    children: [
      {
        path: `tools`,
        element: <MyCRMTools />,
      },
      {
        path: `glass-guide`,
        element: <GlassGuidePage />,
      },
      {
        path: `abr/search/abn`,
        element: <AbnLookupPage />,
      },
      {
        path: `servicing-calculator`,
        element: <ServiceabilityCalculator />,
      },
      {
        path: `ytd-calculator`,
        element: <YTDPayCalculator />,
      },
      {
        path: `property-development-funding-worksheet`,
        element: <PropertyDevelopmentFundingWorksheet />,
      },
      {
        path: `weighted-average-lease-expiry`,
        element: <WeightedAverageLeaseExpiry />,
      },
      {
        path: `statement-of-position`,
        element: <StatementOfPosition />,
      },
      {
        path: `bas-calculator`,
        element: <BASCalculator />,
      },
      ...quotesRoutes(),
      ...equifaxRoutes(),
    ],
  },
];
