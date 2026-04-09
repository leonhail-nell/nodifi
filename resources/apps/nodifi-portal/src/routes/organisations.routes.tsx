import { organisations as paths } from '@nodifi/paths/shared/organisations.paths';
import { RoleTreeViewModeProvider } from '@nodifi/ui';
import { convertModule } from '@nodifi/utils';
import { LoaderFunctionArgs, redirect, RouteObject } from 'react-router';

export const organisationsRoutes = (): RouteObject[] => [
  {
    handle: { context: paths.organisations.path },
    path: paths.organisations.path,
    children: [
      {
        index: true,
        lazy: async () => await import('@nodifi/pages/Organisations/Organisations.page').then(convertModule()),
      },
      {
        path: paths.organisations.create.path,
        lazy: async () => await import('@nodifi/pages/Organisations/CreateOrganisation.page').then(convertModule()),
      },
      {
        lazy: async () => await import('@nodifi/pages/DetailsLayout.page').then(convertModule()),
        handle: { showApplicationBar: true, showTabs: true },
        path: paths.organisations.organisation.path,
        children: [
          {
            index: true,
            loader: async ({ params: { organisation } }: LoaderFunctionArgs) =>
              redirect(paths.organisations.organisation.home.href(organisation)),
          },
          {
            path: paths.organisations.organisation.home.path,
            lazy: async () => await import('@nodifi/pages/Organisations/Home.page').then(convertModule()),
          },
          {
            path: paths.organisations.organisation.introducer.path,
            children: [
              {
                index: true,
                lazy: async () => await import('@nodifi/pages/Organisations/Introducer.page').then(convertModule()),
              },
              {
                handle: { showTabs: false },
                path: paths.organisations.organisation.introducer.applications.path,
                lazy: async () => await import('@nodifi/pages/Organisations/Applications.page').then(convertModule()),
              },
            ],
          },
          {
            path: paths.organisations.organisation.documents.path,
            lazy: async () => await import('@nodifi/pages/Organisations/Documents.page').then(convertModule()),
          },
          {
            handle: { showTabs: false },
            path: paths.organisations.organisation.edit.path,
            lazy: async () =>
              await import('@nodifi/pages/Organisations/EditOrganisationDetails.page').then(convertModule()),
          },
          {
            path: paths.organisations.organisation.relationships.path,
            lazy: async () => await import('@nodifi/pages/Organisations/Relationships.page').then(convertModule()),
          },
          {
            path: paths.organisations.organisation.notes.path,
            lazy: async () => await import('@nodifi/pages/Organisations/Notes.page').then(convertModule()),
          },
          {
            path: paths.organisations.organisation.duplicates.path,
            lazy: async () =>
              await import('@nodifi/pages/Organisations/DuplicateOrganisations.page').then(convertModule()),
          },
          {
            path: paths.organisations.organisation.entityStructure.path,
            element: <RoleTreeViewModeProvider />,
            children: [
              {
                index: true,
                lazy: async () =>
                  await import('@nodifi/pages/Organisations/EntityStructureIndex.page').then(convertModule()),
              },
            ],
          },
          {
            handle: { showTabs: false },
            path: paths.organisations.organisation.applications.path,
            lazy: async () => await import('@nodifi/pages/Organisations/Applications.page').then(convertModule()),
          },
          {
            handle: { showTabs: false },
            path: paths.organisations.organisation.relatedApplications.path,
            lazy: async () =>
              await import('@nodifi/pages/Organisations/RelatedApplications.page').then(convertModule()),
          },
        ],
      },
    ],
  },
];
