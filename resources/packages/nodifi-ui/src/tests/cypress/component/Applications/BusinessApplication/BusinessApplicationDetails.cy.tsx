import { applicationRoutes } from '@/routes';
import { NodifiEnumApplicantType, NodifiEnumValuesApplicationType, NodifiEnumValuesLoanType } from '@/types/enums';
import { application, roleTree } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Business application details', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: () => applicationRoutes(),
      initialRoute: `/v2/applications/${application.get.guid}/loan-details`,
    });
  });

  it('can view business application and navigate between different tabs', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialCompany,
          applicantType: NodifiEnumApplicantType.Business,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.AssetFinance,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
    ]);

    cy.get('span').contains('Loan Details').should('exist');
    cy.get('span').contains('Entities').should('exist');
    cy.get('span').contains('Securities').should('exist');
    cy.get('a').contains('Documents').should('exist');
    cy.get('span').contains('Quotes').should('exist');

    cy.get('span').contains('Loan Details').should('exist');

    cy.contains('h3', 'Business Application').should('exist');
    cy.contains('h5', 'Primary Lender').should('exist');

    cy.get('span').contains('Entities').click();
    cy.contains('Primary Entity').should('exist');

    cy.get('span').contains('Securities').click();
    cy.contains('No securities found').should('exist');

    cy.get('span').contains('Documents').click();
    cy.contains('Your application file folders are still being set up.').should('exist');

    cy.get('span').contains('Quotes').click();
    cy.clickButton('Quote');
    cy.contains('h2', 'Add Quote').should('exist');
  });
});
