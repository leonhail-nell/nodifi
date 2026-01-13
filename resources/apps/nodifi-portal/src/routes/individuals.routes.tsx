import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import { convertModule } from '@nodifi/utils';
import { LoaderFunctionArgs, redirect, RouteObject } from 'react-router';

export const individualsRoutes = (): RouteObject[] => [
  {
    handle: { context: paths.individuals.path },
    path: paths.individuals.path,
    children: [
      {
        index: true,
        lazy: async () => await import('@nodifi/pages/Individuals/Individuals.page').then(convertModule()),
      },
      {
        path: paths.individuals.create.path,
        lazy: async () => await import('@nodifi/pages/Individuals/CreateIndividual.page').then(convertModule()),
      },
      {
        lazy: async () => await import('@nodifi/pages/DetailsLayout.page').then(convertModule()),
        handle: { showApplicationBar: true, showTabs: true },
        path: paths.individuals.individual.path,
        children: [
          {
            index: true,
            loader: async ({ params: { individual } }: LoaderFunctionArgs) =>
              redirect(paths.individuals.individual.home.href(individual)),
          },
          {
            handle: { showTabs: false },
            path: paths.individuals.individual.edit.path,
            lazy: async () =>
              await import('@nodifi/pages/Individuals/EditIndividualDetails.page').then(convertModule()),
          },
          {
            path: paths.individuals.individual.duplicates.path,
            lazy: async () => await import('@nodifi/pages/NewCRM/DuplicateIndividuals.page').then(convertModule()),
          },
          {
            path: paths.individuals.individual.home.path,
            lazy: async () => await import('@nodifi/pages/Individuals/Home.page').then(convertModule()),
          },
          {
            path: paths.individuals.individual.introducer.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@nodifi/pages/NewCRM/Individual/Introducer.page').then(convertModule()),
              },
              {
                path: paths.individuals.individual.introducer.edit.path,
                lazy: async () =>
                  await import('@nodifi/pages/NewCRM/Individual/EditIntroducerDetails.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.individuals.individual.relationships.path,
            lazy: async () => await import('@nodifi/pages/NewCRM/Individual/Relationships.page').then(convertModule()),
          },
          {
            path: paths.individuals.individual.documents.path,
            lazy: async () => await import('@nodifi/pages/Individuals/Documents.page').then(convertModule()),
          },
          {
            path: paths.individuals.individual.notes.path,
            lazy: async () => await import('@nodifi/pages/Individuals/Notes.page').then(convertModule()),
          },
          {
            path: paths.individuals.individual.marketing.path,
            lazy: async () => await import('@nodifi/pages/NewCRM/Individual/Marketing.page').then(convertModule()),
          },
          {
            path: paths.individuals.individual.audit.path,
            lazy: async () => await import('@nodifi/pages/NewCRM/Individual/Audit.page').then(convertModule()),
          },
        ],
      },
    ],
  },
];
