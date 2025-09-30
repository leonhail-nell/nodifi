import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../../../components';
import { SecurityIncidentReport } from '../pages/SecurityIncidentReport.page';
import { GroupSettingsPage } from '../pages/SystemManagementTools/GroupSettings.page';
import { IntegrationSettingsPage } from '../pages/SystemManagementTools/IntegrationSettings.page';
import { SystemManagementToolsPage } from '../pages/SystemManagementTools/SystemManagementTools.page';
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
