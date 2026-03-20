import { individualIntroducerLoader } from '@nodifi/loaders';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import { convertModule } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { LoaderFunctionArgs, redirect, RouteObject } from 'react-router';

export const individualsRoutes = ({ queryClient }: { queryClient: QueryClient }): RouteObject[] => [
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
            lazy: async () => await import('@nodifi/pages/Individuals/DuplicateIndividuals.page').then(convertModule()),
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
                loader: async ({ params: { individual } }: LoaderFunctionArgs) =>
                  await individualIntroducerLoader({ queryClient, individual }),
                lazy: async () => await import('@nodifi/pages/Individuals/Introducer.page').then(convertModule()),
              },
              {
                path: paths.individuals.individual.introducer.introducer.path,
                handle: { showSubTabs: true },
                children: [
                  {
                    index: true,
                    lazy: async () => await import('@nodifi/pages/Individuals/Introducer.page').then(convertModule()),
                  },
                  {
                    handle: { showTabs: false },
                    path: paths.individuals.individual.introducer.introducer.applications.path,
                    lazy: async () => await import('@nodifi/pages/Individuals/Applications.page').then(convertModule()),
                  },
                  {
                    path: `${paths.individuals.individual.introducer.introducer.edit.path}`,
                    handle: { showTabs: false, showSubTabs: false },
                    lazy: async () =>
                      await import('@nodifi/pages/Individuals/EditIntroducerDetails.page').then(convertModule()),
                  },
                ],
              },
            ],
          },
          {
            path: paths.individuals.individual.relationships.path,
            lazy: async () => await import('@nodifi/pages/Individuals/Relationships.page').then(convertModule()),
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
            handle: { showTabs: false },
            path: paths.individuals.individual.applications.path,
            lazy: async () => await import('@nodifi/pages/Individuals/Applications.page').then(convertModule()),
          },
          {
            handle: { showTabs: false },
            path: paths.individuals.individual.relatedApplications.path,
            lazy: async () => await import('@nodifi/pages/Individuals/RelatedApplications.page').then(convertModule()),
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
