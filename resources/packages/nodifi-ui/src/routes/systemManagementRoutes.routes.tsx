import { ErrorBoundary } from '@/components';
import { SecurityIncidentReport } from '@/features';
import { SystemManagementIntegrationSettingsPage, SystemManagementToolsPage } from '@/pages';
import { RouteObject } from 'react-router-dom';
import { referralHubsRoutes } from './referralHubs.routes';

export const systemManagementRoutes = (): RouteObject[] => [
  {
    errorElement: <ErrorBoundary />,
    children: [
      {
        path: 'system-management',
        children: [
          {
            index: true,
            element: <SystemManagementToolsPage />,
          },
          {
            path: 'integrations',
            element: <SystemManagementIntegrationSettingsPage />,
          },
        ],
      },
      {
        path: 'report-incident',
        element: <SecurityIncidentReport />,
      },
      ...referralHubsRoutes(),
    ],
  },
];
