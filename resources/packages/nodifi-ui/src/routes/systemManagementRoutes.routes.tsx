import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../components';
import {
  GroupSettingsPage,
  IntegrationSettingsPage,
  SecurityIncidentReport,
  SystemManagementToolsPage,
} from '../pages';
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
            element: <IntegrationSettingsPage />,
          },
          {
            path: 'group-settings',
            element: <GroupSettingsPage />,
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
