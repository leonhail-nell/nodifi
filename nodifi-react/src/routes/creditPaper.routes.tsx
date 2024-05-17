import { ErrorBoundary } from '@/components';
import { CreditPapersIndex, NoPrimaryEntity, ViewCreditPaper } from '@/pages';
import { CreditPaperWizard } from '@/pages/CommercialLending/CreditPapers/CreditPaperWizard.page';
import { HttpClientInterface, updateDocumentTitle } from '@/utils';
import { RouteObject, redirect } from 'react-router-dom';

export const creditPaperRoutes = (client: HttpClientInterface): RouteObject[] => {
  return [
    {
      path: 'credit-papers',
      errorElement: <ErrorBoundary />,
      children: [
        {
          index: true,
          loader: async ({ params }) => {
            updateDocumentTitle('Credit Paper - Credit Papers');

            const roleTreeData = await client.get<App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData, unknown>(
              `applications/${params.application}/forms/role-tree`
            );

            if (roleTreeData.structures.length === 0) {
              throw redirect('./no-primary-entity');
            }

            return true;
          },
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
        {
          path: 'no-primary-entity',
          element: <NoPrimaryEntity priorToDescription={'adding a credit paper'} />,
        },
      ],
    },
  ];
};
