import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../../../components';
import { SimpleKYCProvider } from '../../../providers';
import { SimpleKYCPage } from '../pages/SimpleKYC/SimpleKYC.page';
import { SimpleKYCNewReport } from '../pages/SimpleKYC/SimpleKYCNewReport.page';
import { SimpleKYCTreeViewPage } from '../pages/SimpleKYC/SimpleKYCTreeView.page';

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
