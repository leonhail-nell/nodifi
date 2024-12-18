import { nodifiToolsRoutes } from '@/routes';

describe('ServiceabilityCalculatorFormWrapper', () => {
  beforeEach(() =>
    cy.mountRouterComponent({
      routeObject: nodifiToolsRoutes,
      initialRoute: '/servicing-calculator',
    })
  );

  it('renders and contains correct fields', () => {
    cy.contains('Number of Applicants').should('exist');
    cy.contains('Relationship Status').should('exist');
    cy.contains('Number of Dependants').should('exist');
    cy.contains('Residential Status').should('exist');
    cy.contains('Monthly Accommodation').should('exist');
    cy.contains('Credit Card Limit').should('exist');
    cy.contains('Other Monthly Liabilities').should('exist');
    cy.contains('Monthly General Living').should('exist');
    cy.contains('Net Monthly (Primary Applicant)').should('exist');
    cy.contains('New Payment Estimate').should('exist');

    cy.contains('Net Monthly (Secondary Applicant)').should('not.exist');
    cy.contains('Mortgage Balance').should('not.exist');
  });

  it('toggles secondary applicant field', () => {
    cy.radioByName('applicants', ['2']);
    cy.contains('Net Monthly (Secondary Applicant)').should('exist');

    cy.radioByName('applicants', ['1']);
    cy.contains('Net Monthly (Secondary Applicant)').should('not.exist');
  });

  it('toggles mortgage field', () => {
    cy.autocomplete('residentialStatus', ['Mortgage - Owner Occupied']);
    cy.contains('Mortgage Balance').should('exist');

    cy.autocomplete('residentialStatus', ['Employer Provided']);
    cy.contains('Mortgage Balance').should('not.exist');
  });
});
