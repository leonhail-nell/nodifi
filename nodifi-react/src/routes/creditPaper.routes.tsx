import { CreditPapersIndex, ViewCreditPaper } from '@/pages';
import { CreditPaperWizard } from '@/pages/CommercialLending/CreditPapers/CreditPaperWizard.page';
import { HttpClientInterface, updateDocumentTitle } from '@/utils';
import { RouteObject, redirect } from 'react-router-dom';

export const creditPaperRoutes = (client: HttpClientInterface): RouteObject[] => {
  return [
    {
      path: 'credit-papers',
      children: [
        {
          index: true,
          element: <CreditPapersIndex />,
          loader: () => updateDocumentTitle('Credit Paper - Credit Papers'),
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
          loader: async ({ params }) => {
            const exisitingPaper = await client.get<
              App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperData,
              unknown
            >(`applications/${params.application}/forms/credit-papers/${params.creditPaper}`);

            if (!exisitingPaper.isDraft) {
              throw redirect('../');
            }

            return exisitingPaper;
          },
          element: <CreditPaperWizard />,
        },
      ],
    },
  ];
};
