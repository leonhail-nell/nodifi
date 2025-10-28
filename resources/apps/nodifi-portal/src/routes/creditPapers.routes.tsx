import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { ErrorBoundary } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { RouteObject } from 'react-router-dom';

export const creditPapersRoutes = (): RouteObject[] => [
  {
    path: paths.applications.application.commercial.creditPapers.path,
    errorElement: <ErrorBoundary />,
    children: [
      {
        index: true,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/Commercial/CreditPapers/CreditPapersIndex.page').then(
            convertModule()
          ),
      },
      {
        path: paths.applications.application.commercial.creditPapers.creditPaper.existing.path,
        lazy: async () =>
          await import(
            '@nodifi/pages/Applications/Application/Commercial/CreditPapers/CreditPaperViewExisting.page'
          ).then(convertModule()),
      },
      {
        path: paths.applications.application.commercial.creditPapers.creditPaper.path,
        children: [
          {
            lazy: async () =>
              await import(
                '@nodifi/pages/Applications/Application/Commercial/CreditPapers/CreditPaperLayout.page'
              ).then(convertModule()),
            children: [
              {
                path: paths.applications.application.commercial.creditPapers.creditPaper.edit.path,
                lazy: async () =>
                  await import(
                    '@nodifi/pages/Applications/Application/Commercial/CreditPapers/CreditPaperContent.page'
                  ).then(convertModule()),
              },
              {
                path: paths.applications.application.commercial.creditPapers.creditPaper.export.path,
                lazy: async () =>
                  await import(
                    '@nodifi/pages/Applications/Application/Commercial/CreditPapers/CreditPaperExport.page'
                  ).then(convertModule()),
              },
            ],
          },
        ],
      },
      {
        path: paths.applications.application.commercial.creditPapers.noPrimaryEntity.path,
        lazy: async () =>
          await import('@nodifi/pages/Applications/Application/Commercial/NoPrimaryEntity.page').then(convertModule()),
      },
    ],
  },
];
