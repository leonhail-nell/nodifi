import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../components';
import {
  CreditPaperContent,
  CreditPaperExport,
  CreditPaperLayout,
  CreditPapersIndex,
  CreditPaperViewExisting,
  NoPrimaryEntity,
} from '../pages';
import { CreditPapersLoader } from './loaders/CreditPapersLoader.loader';

export const creditPaperRoutes = (): RouteObject[] => {
  return [
    {
      path: 'credit-papers',
      errorElement: <ErrorBoundary />,
      children: [
        {
          index: true,
          element: (
            <CreditPapersLoader>
              <CreditPapersIndex />
            </CreditPapersLoader>
          ),
        },
        {
          path: ':creditPaper/existing',
          element: <CreditPaperViewExisting />,
        },
        {
          path: ':creditPaper',
          children: [
            {
              element: <CreditPaperLayout />,
              children: [
                {
                  path: 'edit',
                  element: <CreditPaperContent />,
                },
                {
                  path: 'export',
                  element: <CreditPaperExport />,
                },
              ],
            },
          ],
        },
        {
          path: 'no-primary-entity',
          element: <NoPrimaryEntity description={'Please add a primary entity prior to adding a credit paper.'} />,
        },
      ],
    },
  ];
};
