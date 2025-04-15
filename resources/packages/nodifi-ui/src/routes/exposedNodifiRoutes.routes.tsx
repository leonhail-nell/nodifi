import { Outlet, RouteObject } from 'react-router-dom';
import { BaseProvider } from '../providers/BaseProvider';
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
