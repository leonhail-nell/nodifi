import { BaseProvider } from '@/providers';
import { Outlet, RouteObject } from 'react-router-dom';
import { applicationRoutes } from './applicationRoutes.routes';
import { referralHubsRoutes } from './referralHubs.routes';

export const exposedNodifiRoutes = (apiUrl: string): RouteObject[] => [
  {
    element: (
      <BaseProvider apiUrl={apiUrl ?? ''}>
        <Outlet />
      </BaseProvider>
    ),
    children: [...applicationRoutes(), ...referralHubsRoutes()],
  },
];
