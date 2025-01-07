import { applicationRoutes } from '@/routes';
import { NodifiEnumApplicantType, NodifiEnumValuesApplicationType, NodifiEnumValuesLoanType } from '@/types/enums';
import { application, roleTree } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Business application details', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: () => applicationRoutes(),
      initialRoute: `/v2/applications/${application.get.guid}/entities`,
    });
  });

  it('can view business application and navigate between different tabs', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialLending,
          applicantType: NodifiEnumApplicantType.Business,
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
    cy.get('span').contains('Entities').should('exist');
    cy.get('span').contains('Feasibility').should('exist');
    cy.get('a').contains('Credit Papers').should('exist');
    cy.get('span').contains('Documents').should('exist');

    cy.contains('Primary Entity').should('exist');

    cy.get('span').contains('Feasibility').click();
    cy.get('span').contains('Credit Papers').click();

    cy.get('span').contains('Documents').click();
    cy.contains('Your application file folders are still being set up.').should('exist');
  });
});
