import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../components';
import { LoginIndex } from '../pages';

export const loginRoutes = (): RouteObject[] => {
  return [
    {
      path: '/login',
      element: <LoginIndex />,
      errorElement: <ErrorBoundary />,
    },
  ];
};
