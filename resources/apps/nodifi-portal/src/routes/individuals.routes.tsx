import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import { RouteObject } from 'react-router-dom';

export const individualsRoutes = (): RouteObject[] => [
  {
    handle: { context: paths.individuals.path },
    path: paths.individuals.path,
    children: [
      {
        index: true,
      },
    ],
  },
];
