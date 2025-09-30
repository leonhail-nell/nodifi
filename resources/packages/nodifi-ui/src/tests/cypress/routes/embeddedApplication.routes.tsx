import { Navigate, RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../../../components';
import { SmsWidgetPage } from '../pages/SmsWidget.page';

export const embeddedApplicationRoutes = (): RouteObject[] => [
  {
    path: `applications/:application`,
    errorElement: <ErrorBoundary />,
    children: [
      {
        index: true,
        element: <Navigate to={'./sms-widget'} />,
      },
      {
        path: 'sms-widget',
        element: <SmsWidgetPage />,
      },
    ],
  },
];
