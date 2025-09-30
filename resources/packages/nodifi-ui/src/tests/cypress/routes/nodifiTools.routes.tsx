import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../../../components';
import { AbnLookup } from '../pages/AbnLookup.page';
import { BASCalculator } from '../pages/BASCalculator.page';
import { GlassGuide } from '../pages/GlassGuide.page';
import { MyCRMTools } from '../pages/MyCRMTools.page';
import { PropertyDevelopmentFundingWorksheet } from '../pages/PropertyDevelopmentFundingWorksheet.page';
import { ServiceabilityCalculator } from '../pages/ServiceabilityCalculator.page';
import { StatementOfPosition } from '../pages/StatementOfPosition.page';
import { WeightedAverageLeaseExpiry } from '../pages/WeightedAverageLeaseExpiry.page';
import { YTDPayCalculator } from '../pages/YTDPayCalculator.page';
import { equifaxRoutes } from './equifax.routes';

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
        element: <GlassGuide />,
      },
      {
        path: `abr/search/abn`,
        element: <AbnLookup />,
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
      ...equifaxRoutes(),
    ],
  },
];
