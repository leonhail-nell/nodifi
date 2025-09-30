import { RouteObject } from 'react-router-dom';
import { ErrorBoundary } from '../../../components';
import { CreditPaperContent } from '../pages/CommercialLending/CreditPapers/CreditPaperContent.page';
import { CreditPaperExport } from '../pages/CommercialLending/CreditPapers/CreditPaperExport.page';
import { CreditPaperLayout } from '../pages/CommercialLending/CreditPapers/CreditPaperLayout.page';
import { CreditPapersIndex } from '../pages/CommercialLending/CreditPapers/CreditPapersIndex.page';
import { CreditPaperViewExisting } from '../pages/CommercialLending/CreditPapers/CreditPaperViewExisting.page';
import { NoPrimaryEntity } from '../pages/CommercialLending/Discovery/NoPrimaryEntity.page';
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
          element: <NoPrimaryEntity />,
        },
      ],
    },
  ];
};
