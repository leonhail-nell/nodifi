import { NodifiEnumApplicantType, NodifiEnumValuesApplicationStatus, NodifiEnumValuesApplicationType, NodifiEnumValuesLoanType } from '@/types/enums';
import { application, roleTree } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Business application details', () => {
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

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);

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

  it('show the business application functionality for a co-pilot application with submit availability', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialCompany,
          applicantType: NodifiEnumApplicantType.Business,
          status: NodifiEnumValuesApplicationStatus.Draft,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.AssetFinance,
            financeForBusiness: true,
          },
          applicationUserContext: {
            ...application.get.applicationUserContext,
            isCoPilotReferredBy: true,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);

    cy.get('span').contains('Loan Details').should('exist');
    cy.get('span').contains('Entities').should('exist');
    cy.get('span').contains('Securities').should('exist');
    cy.get('a').contains('Documents').should('exist');
    cy.get('span').contains('Quotes').should('exist');
    cy.contains('h4', 'Co-Pilot Referral').should('exist');
    cy.contains('h6', NodifiEnumValuesApplicationStatus.Draft).should('exist');
    cy.contains('button', 'Submit To Lender').should('not.exist');

    cy.clickButton('More')
      .letItCook();

    cy.contains('Submit CoPilot Application')
      .should('exist')
      .click();

    cy.contains('h6', 'Submit Co-Pilot').should('exist');
    cy.clickButton('Submit Co-Pilot');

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

