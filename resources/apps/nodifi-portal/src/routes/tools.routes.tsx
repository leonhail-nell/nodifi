import { crmLoader } from '@nodifi/loaders';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { RouteObject } from 'react-router-dom';

export const toolsRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
  {
    id: paths.tools.path,
    path: paths.tools.path,
    loader: async () => await crmLoader({ queryClient }),
    children: [
      {
        index: true,
        lazy: async () => await import('@/pages/MyCRMTools.page').then(convertModule()),
      },
      {
        path: paths.tools.glassGuide.path,
        lazy: async () => await import('@nodifi/pages/Tools/GlassGuide.page').then(convertModule()),
      },
      {
        path: paths.tools.abnLookup.path,
        lazy: async () => await import('@nodifi/pages/Tools/AbnLookup.page').then(convertModule()),
      },
      {
        path: paths.tools.servicingCalculator.path,
        lazy: async () => await import('@nodifi/pages/Tools/ServiceabilityCalculator.page').then(convertModule()),
      },
      {
        path: paths.tools.ytdPayCalculator.path,
        lazy: async () => await import('@nodifi/pages/Tools/YTDPayCalculator.page').then(convertModule()),
      },
      {
        path: paths.tools.propertyDevelopmentFundingWorksheet.path,
        lazy: async () =>
          await import('@nodifi/pages/Tools/PropertyDevelopmentFundingWorksheet.page').then(convertModule()),
      },
      {
        path: paths.tools.weightedAverageLeaseExpiry.path,
        lazy: async () => await import('@nodifi/pages/Tools/WeightedAverageLeaseExpiry.page').then(convertModule()),
      },
      {
        path: paths.tools.statementOfPosition.path,
        lazy: async () => await import('@nodifi/pages/Tools/StatementOfPosition.page').then(convertModule()),
      },
      {
        path: paths.tools.basCalculator.path,
        lazy: async () => await import('@nodifi/pages/Tools/BASCalculator.page').then(convertModule()),
      },
      {
        path: paths.tools.equifax.path,
        children: [
          {
            index: true,
            lazy: async () => await import('@nodifi/pages/Tools/Equifax/Equifax.page').then(convertModule()),
          },
          {
            path: paths.tools.equifax.scoreSeeker.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import('@nodifi/pages/Tools/Equifax/EquifaxNewScoreSeeker.page').then(convertModule()),
              },
              {
                path: paths.tools.equifax.scoreSeeker.report.path,
                children: [
                  {
                    index: true,
                    lazy: async () =>
                      await import('@nodifi/pages/Tools/Equifax/EquifaxScoreSeekerReport.page').then(convertModule()),
                  },
                  {
                    path: paths.tools.equifax.scoreSeeker.edit.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Tools/Equifax/EquifaxNewScoreSeeker.page').then(convertModule()),
                  },
                ],
              },
            ],
          },
          {
            path: paths.tools.equifax.apply.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import('@nodifi/pages/Tools/Equifax/EquifaxNewApplyReport.page').then(convertModule()),
              },
              {
                path: paths.tools.equifax.apply.report.path,
                children: [
                  {
                    index: true,
                    lazy: async () =>
                      await import('@nodifi/pages/Tools/Equifax/EquifaxApplyReport.page').then(convertModule()),
                  },
                  {
                    path: paths.tools.equifax.apply.edit.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Tools/Equifax/EquifaxNewApplyReport.page').then(convertModule()),
                  },
                ],
              },
            ],
          },
          {
            path: paths.tools.equifax.commercialApply.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import('@nodifi/pages/Tools/Equifax/EquifaxNewCommercialApplyReport.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.tools.equifax.commercialApply.report.path,
                children: [
                  {
                    index: true,
                    lazy: async () =>
                      await import('@nodifi/pages/Tools/Equifax/EquifaxCommercialApplyReport.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.tools.equifax.commercialApply.edit.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Tools/Equifax/EquifaxNewCommercialApplyReport.page').then(
                        convertModule()
                      ),
                  },
                ],
              },
            ],
          },
          {
            path: paths.tools.equifax.ppsr.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import('@nodifi/pages/Tools/Equifax/EquifaxNewPPSRReport.page').then(convertModule()),
              },
              {
                path: paths.tools.equifax.ppsr.report.path,
                children: [
                  {
                    index: true,
                    lazy: async () =>
                      await import('@nodifi/pages/Tools/Equifax/EquifaxPPSRDetails.page').then(convertModule()),
                  },
                  {
                    path: paths.tools.equifax.ppsr.edit.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Tools/Equifax/EquifaxNewPPSRReport.page').then(convertModule()),
                  },
                ],
              },
            ],
          },
          {
            path: paths.tools.equifax.beneficialOwner.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import('@nodifi/pages/Tools/Equifax/EquifaxCompanyBeneficialOwnership.page').then(
                    convertModule()
                  ),
              },
              {
                path: paths.tools.equifax.beneficialOwner.report.path,
                children: [
                  {
                    index: true,
                    lazy: async () =>
                      await import('@nodifi/pages/Tools/Equifax/EquifaxCompanyBeneficialOwnershipReport.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.tools.equifax.beneficialOwner.edit.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Tools/Equifax/EquifaxCompanyBeneficialOwnership.page').then(
                        convertModule()
                      ),
                  },
                ],
              },
            ],
          },
          {
            path: paths.tools.equifax.companyFileCurrent.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import('@nodifi/pages/Tools/Equifax/EquifaxCompanyFileCurrent.page').then(convertModule()),
              },
              {
                path: paths.tools.equifax.companyFileCurrent.report.path,
                children: [
                  {
                    index: true,
                    lazy: async () =>
                      await import('@nodifi/pages/Tools/Equifax/EquifaxCompanyFileCurrentReport.page').then(
                        convertModule()
                      ),
                  },
                  {
                    path: paths.tools.equifax.companyFileCurrent.edit.path,
                    lazy: async () =>
                      await import('@nodifi/pages/Tools/Equifax/EquifaxCompanyFileCurrent.page').then(convertModule()),
                  },
                ],
              },
            ],
          },
        ],
      },
    ],
  },
];
