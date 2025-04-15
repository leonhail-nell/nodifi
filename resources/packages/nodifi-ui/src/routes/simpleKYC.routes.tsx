import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../components';
import { SimpleKYCNewReport, SimpleKYCPage, SimpleKYCTreeViewPage } from '../pages';
import { SimpleKYCProvider } from '../providers';

export const simpleKYCRoutes = (): RouteObject[] => [
  {
    path: `simplekyc`,
    errorElement: <ErrorBoundary />,
    element: <SimpleKYCProvider />,
    children: [
      {
        index: true,
        element: <SimpleKYCPage />,
      },
      {
        path: 'new',
        element: <SimpleKYCNewReport />,
      },
      {
        path: 'tree-view/:id',
        element: <SimpleKYCTreeViewPage />,
      },
    ],
  },
];
