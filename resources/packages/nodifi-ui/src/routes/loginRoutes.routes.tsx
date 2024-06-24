import { ErrorBoundary } from '@/components';
import { LoginIndex } from '@/pages';
import { RouteObject } from 'react-router-dom';

export const loginRoutes = (): RouteObject[] => {
  return [
    {
      path: '/login',
      element: <LoginIndex />,
      errorElement: <ErrorBoundary />,
    },
  ];
};
