import { ErrorBoundary } from '@/components';
import { CreditPapersIndex, NoPrimaryEntity, ViewCreditPaper } from '@/pages';
import { CreditPaperWizard } from '@/pages/CommercialLending/CreditPapers/CreditPaperWizard.page';
import { RouteObject } from 'react-router-dom';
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
          path: ':creditPaper',
          children: [
            {
              index: true,
              element: <ViewCreditPaper />,
            },
            {
              path: 'edit',
              element: <CreditPaperWizard />,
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
