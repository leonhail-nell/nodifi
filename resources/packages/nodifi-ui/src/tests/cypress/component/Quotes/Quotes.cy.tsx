import { quotesRoutes } from '@/routes';

describe('Quotes', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: quotesRoutes,
      initialRoute: '/quotes',
    });
  });

  it('renders with a list of quotes', () => {
    cy.getByData('quotes-table').should('exist');
    cy.contains('Quote Estimates').should('exist');
    cy.contains('Quote').should('exist');
    cy.getByData('quotes-table').find('tbody').find('tr').should('have.length', 10);
    cy.contains('Named Quote').should('exist');
    cy.scrollTo('bottom');
    cy.getByData('quotes-table').find('tbody').find('tr').should('have.length', 13);
    cy.contains('The Last Quote on Page Two').should('exist');
  });

  it('redirects to create quotes page', () => {
    cy.getByData('page-quote-button').should('exist');
    cy.getByData('page-quote-button').click();
    cy.contains('Quote Wizard').should('exist');
    cy.contains('Add New Template').should('exist');
  });

  it('redirects to edit quote page', () => {
    cy.getByData('quotes-table').find('tbody').find('tr').first().scrollIntoView().click();
    cy.contains('Quote Estimate').should('exist');
    cy.contains('Quote Customisation').should('exist');
    cy.contains('Quote Estimate').should('exist');
    cy.contains('Results').should('exist');
    cy.contains('Asset Details').should('exist');
    cy.contains('Loan Requirement Details').should('exist');
    cy.contains('Applicant Situation').should('exist');
  });
});
