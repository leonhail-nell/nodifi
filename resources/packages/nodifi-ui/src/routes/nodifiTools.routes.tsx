import { ErrorBoundary } from '@/components';
import {
  AbnLookupFeature,
  BASCalculator,
  GlassGuideFeature,
  PropertyDevelopmentFundingWorksheet,
  ServiceabilityCalculator,
  StatementOfPosition,
  WeightedAverageLeaseExpiry,
  YTDPayCalculator,
} from '@/features';
import { MyCRMToolsPage } from '@/pages';
import { equifaxRoutes, quotesRoutes } from '@/routes';
import { RouteObject } from 'react-router-dom';

export const nodifiToolsRoutes = (): RouteObject[] => [
  {
    errorElement: <ErrorBoundary />,
    children: [
      {
        path: `tools`,
        element: <MyCRMToolsPage />,
      },
      {
        path: `glass-guide`,
        element: <GlassGuideFeature />,
      },
      {
        path: `abr/search/abn`,
        element: <AbnLookupFeature />,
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
