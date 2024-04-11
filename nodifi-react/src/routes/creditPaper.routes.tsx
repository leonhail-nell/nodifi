import { CreditPapersIndex, ViewCreditPaper } from '@/pages';
import { CreditPaperWizard } from '@/pages/CommercialLending/CreditPapers/CreditPaperWizard.page';
import { RouteObject } from 'react-router-dom';

export const creditPaperRoutes = (): RouteObject[] => {
  return [
    {
      path: 'credit-papers',
      children: [
        {
          index: true,
          element: <CreditPapersIndex />,
        },
        {
          path: 'create',
          element: <CreditPaperWizard />,
        },
        {
          path: ':creditPaper',
          element: <ViewCreditPaper />,
        },
        {
          path: ':creditPaper/edit',
          element: <CreditPaperWizard />,
        },
      ],
    },
  ];
};
