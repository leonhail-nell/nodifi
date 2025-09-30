import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../../../components';
import { EquifaxPage } from '../pages/Equifax/Equifax.page';
import { EquifaxApplyReportPage } from '../pages/Equifax/EquifaxApplyReport.page';
import { EquifaxCommercialApplyReportPage } from '../pages/Equifax/EquifaxCommercialApplyReport.page';
import { EquifaxCompanyBeneficialOwnership } from '../pages/Equifax/EquifaxCompanyBeneficialOwnership.page';
import { EquifaxCompanyBeneficialOwnershipReport } from '../pages/Equifax/EquifaxCompanyBeneficialOwnershipReport.page';
import { EquifaxCompanyFileCurrentPage } from '../pages/Equifax/EquifaxCompanyFileCurrent.page';
import { EquifaxCompanyFileCurrentReportPage } from '../pages/Equifax/EquifaxCompanyFileCurrentReport.page';
import { EquifaxNewApplyReportPage } from '../pages/Equifax/EquifaxNewApplyReport.page';
import { EquifaxNewCommercialApplyReportPage } from '../pages/Equifax/EquifaxNewCommercialApplyReport.page';
import { EquifaxNewPPSRReportPage } from '../pages/Equifax/EquifaxNewPPSRReport.page';
import { EquifaxNewScoreSeekerPage } from '../pages/Equifax/EquifaxNewScoreSeeker.page';
import { EquifaxPPSRDetailsPage } from '../pages/Equifax/EquifaxPPSRDetails.page';
import { EquifaxScoreSeekerReportPage } from '../pages/Equifax/EquifaxScoreSeekerReport.page';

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
