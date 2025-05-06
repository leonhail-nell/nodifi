import { convertModule } from '@/utils/convertModule';
import { paths } from './paths';

export const applicationRoutes = [
  {
    path: paths.home.path,
    lazy: async () => await import('@/pages/Home.page').then(convertModule()),
  },
];
