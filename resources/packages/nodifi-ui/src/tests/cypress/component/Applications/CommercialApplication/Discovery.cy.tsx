import { ApplicationErrorBoundary } from '@/components';
import { NavigationProvider } from '@/providers';
import { ApplicationLoader, commercialLendingRoutes } from '@/routes';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@/types/enums';
import { application, roleTree } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Discovery', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: () => [
        {
          path: `v2/applications/:application`,
          errorElement: <ApplicationErrorBoundary />,
          children: [
            {
              element: <NavigationProvider />,
              children: [
                {
                  index: true,
                  element: <ApplicationLoader />,
                },
                ...commercialLendingRoutes(),
              ],
            },
          ],
        },
      ],
      initialRoute: `/v2/applications/${application.get.guid}/commercial/discovery`,
    });

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialLending,
          applicantType: NodifiEnumApplicantType.Business,
          applicationFormType: EnumsApplicationsApplicationFormType.Commercial,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unknown,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
    ]);
  });

  it('can renders the discovery step', () => {
    cy.contains('h6', 'Primary Entity').should('exist');
  });
});
