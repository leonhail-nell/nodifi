import { applicationRoutes } from '@/routes';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@/types/enums';
import { application, applicationType } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Individual application details', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: () => applicationRoutes(),
      initialRoute: `/v2/applications/${application.get.guid}/loan-details`,
    });
  });

  it('can view individual application and navigate between different tabs', () => {
    cy.get('span').contains('Loan Details').should('exist');
    cy.get('span').contains('Securities').should('exist');
    cy.get('span').contains('Servicing').should('exist');
    cy.get('a').contains('Application').should('exist');
    cy.get('span').contains('Documents').should('exist');
    cy.get('span').contains('Quotes').should('exist');

    cy.contains('h3', 'Individual Application').should('exist');
    cy.contains('h5', 'Primary Lender').should('exist');

    cy.get('span').contains('Securities').click();
    cy.contains('No securities found').should('exist');

    cy.get('span').contains('Servicing').click();
    cy.contains('Monthly Income').should('exist');
    cy.contains('Monthly Expenses').should('exist');

    cy.get('a').contains('Application').click();
    cy.contains('General Expenses').should('exist');
    cy.contains('Assets & Liabilities').should('exist');
    cy.contains('References').should('exist');

    cy.get('span').contains('Documents').click();
    cy.contains('Your application file folders are still being set up.').should('exist');

    cy.get('span').contains('Quotes').click();
    cy.clickButton('Quote');
    cy.contains('h2', 'Add Quote').should('exist');
  });

  it('can view individual application for business and navigate between different tabs', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialSoleTrader,
          applicantType: NodifiEnumApplicantType.Person,
          applicationFormType: EnumsApplicationsApplicationFormType.Individual,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.AssetFinance,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
        return HttpResponse.json(applicationType.get.business.secured);
      }),
    ]);

    cy.get('span').contains('Loan Details').should('exist');
    cy.get('span').contains('Securities').should('exist');
    cy.get('span').contains('Servicing').should('exist');
    cy.get('a').contains('Application').should('exist');
    cy.get('span').contains('Documents').should('exist');
    cy.get('span').contains('Quotes').should('exist');

    cy.contains('h3', 'Individual Application').should('exist');
    cy.contains('h5', 'Primary Lender').should('exist');

    cy.get('span').contains('Securities').click();
    cy.contains('No securities found').should('exist');

    cy.get('span').contains('Servicing').click();
    cy.contains('Monthly Income').should('exist');
    cy.contains('Monthly Expenses').should('exist');

    cy.get('a').contains('Application').click();
    cy.contains('General Expenses').should('exist');
    cy.contains('Assets & Liabilities').should('exist');
    cy.contains('References').should('exist');

    cy.get('span').contains('Documents').click();
    cy.contains('Your application file folders are still being set up.').should('exist');

    cy.get('span').contains('Quotes').click();
    cy.clickButton('Quote');
    cy.contains('h2', 'Add Quote').should('exist');
  });
});
