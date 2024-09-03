import { ErrorBoundary } from '@/components';
import {
  EquifaxApplyReportPage,
  EquifaxCommercialApplyReportPage,
  EquifaxNewApplyReportPage,
  EquifaxNewCommercialApplyReportPage,
  EquifaxNewPPSRReportPage,
  EquifaxNewScoreSeekerPage,
  EquifaxPage,
  EquifaxPPSRDetailsPage,
  EquifaxScoreSeekerReportPage,
} from '@/pages';
import { RouteObject } from 'react-router-dom';

export const equifaxRoutes = (): RouteObject[] => [
  {
    path: `equifax`,
    errorElement: <ErrorBoundary />,
    children: [
      {
        index: true,
        element: <EquifaxPage />,
      },
      {
        path: 'score-seeker',
        children: [
          {
            index: true,
            element: <EquifaxNewScoreSeekerPage />,
          },
          {
            path: ':id',
            children: [
              {
                index: true,
                element: <EquifaxScoreSeekerReportPage />,
              },
              {
                path: 'edit',
                element: <EquifaxNewScoreSeekerPage />,
              },
            ],
          },
        ],
      },
      {
        path: 'apply',
        children: [
          {
            index: true,
            element: <EquifaxNewApplyReportPage />,
          },
          {
            path: ':id',
            children: [
              {
                index: true,
                element: <EquifaxApplyReportPage />,
              },
              {
                path: 'edit',
                element: <EquifaxNewApplyReportPage />,
              },
            ],
          },
        ],
      },
      {
        path: 'commercial-apply',
        children: [
          {
            index: true,
            element: <EquifaxNewCommercialApplyReportPage />,
          },
          {
            path: ':id',
            children: [
              {
                index: true,
                element: <EquifaxCommercialApplyReportPage />,
              },
              {
                path: 'edit',
                element: <EquifaxNewCommercialApplyReportPage />,
              },
            ],
          },
        ],
      },
      {
        path: 'ppsr',
        children: [
          {
            index: true,
            element: <EquifaxNewPPSRReportPage />,
          },
          {
            path: ':id',
            children: [
              {
                index: true,
                element: <EquifaxPPSRDetailsPage />,
              },
              {
                path: 'edit',
                element: <EquifaxNewPPSRReportPage />,
              },
            ],
          },
        ],
      },
    ],
  },
];
