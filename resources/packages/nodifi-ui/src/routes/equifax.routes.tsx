import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../components';
import {
  EquifaxApplyReportPage,
  EquifaxCommercialApplyReportPage,
  EquifaxCompanyBeneficialOwnership,
  EquifaxCompanyBeneficialOwnershipReport,
  EquifaxCompanyFileCurrentPage,
  EquifaxCompanyFileCurrentReportPage,
  EquifaxNewApplyReportPage,
  EquifaxNewCommercialApplyReportPage,
  EquifaxNewPPSRReportPage,
  EquifaxNewScoreSeekerPage,
  EquifaxPage,
  EquifaxPPSRDetailsPage,
  EquifaxScoreSeekerReportPage,
} from '../pages';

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
      {
        path: 'beneficial-owner',
        children: [
          {
            index: true,
            element: <EquifaxCompanyBeneficialOwnership />,
          },
          {
            path: ':id',
            children: [
              {
                index: true,
                element: <EquifaxCompanyBeneficialOwnershipReport />,
              },
              {
                path: 'edit',
                element: <EquifaxCompanyBeneficialOwnership />,
              },
            ],
          },
        ],
      },
      {
        path: 'company-file-current',
        children: [
          {
            index: true,
            element: <EquifaxCompanyFileCurrentPage />,
          },
          {
            path: ':id',
            children: [
              {
                index: true,
                element: <EquifaxCompanyFileCurrentReportPage />,
              },
              {
                path: 'edit',
                element: <EquifaxCompanyFileCurrentPage />,
              },
            ],
          },
        ],
      },
    ],
  },
];
