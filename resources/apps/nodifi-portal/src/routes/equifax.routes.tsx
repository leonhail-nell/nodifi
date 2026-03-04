import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { convertModule } from '@nodifi/utils';
import { RouteObject } from 'react-router';

export const equifaxRoutes = (): RouteObject[] => [
  {
    path: paths.equifax.path,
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
              await import('@nodifi/pages/Tools/Equifax/EquifaxNewCommercialApplyReport.page').then(convertModule()),
          },
          {
            path: paths.tools.equifax.commercialApply.report.path,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import('@nodifi/pages/Tools/Equifax/EquifaxCommercialApplyReport.page').then(convertModule()),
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
              await import('@nodifi/pages/Tools/Equifax/EquifaxCompanyBeneficialOwnership.page').then(convertModule()),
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
];
