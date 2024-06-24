import { ErrorBoundary } from '@/components';
import { SmsWidgetPage } from '@/pages';
import { Navigate, RouteObject } from 'react-router-dom';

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
