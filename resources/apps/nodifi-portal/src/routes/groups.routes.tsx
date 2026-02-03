import { groups as paths } from '@nodifi/paths/shared/groups.paths';
import { convertModule } from '@nodifi/utils';
import { LoaderFunctionArgs, redirect, RouteObject } from 'react-router';

export const groupsRoutes = (): RouteObject[] => [
  {
    handle: { context: paths.groups.path },
    path: paths.groups.path,
    children: [
      {
        index: true,
        lazy: async () => await import('@nodifi/pages/Groups/Groups.page').then(convertModule()),
      },
      {
        path: paths.groups.create.path,
        lazy: async () => await import('@nodifi/pages/Groups/CreateGroup.page').then(convertModule()),
      },
      {
        lazy: async () => await import('@nodifi/pages/DetailsLayout.page').then(convertModule()),
        handle: { showTabs: true, showApplicationBar: true },
        path: paths.groups.group.path,
        children: [
          {
            index: true,
            loader: async ({ params: { group } }: LoaderFunctionArgs) =>
              redirect(paths.groups.group.overview.href(group)),
          },
          {
            path: paths.groups.group.overview.path,
            lazy: async () => await import('@nodifi/pages/Groups/GroupOverview.page').then(convertModule()),
          },
          {
            path: paths.groups.group.members.path,
            lazy: async () => await import('@nodifi/pages/Groups/GroupMembers.page').then(convertModule()),
          },
        ],
      },
    ],
  },
];
