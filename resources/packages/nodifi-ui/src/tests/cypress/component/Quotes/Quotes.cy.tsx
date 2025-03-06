import { currentUser } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

describe('Quotes', () => {
  beforeEach(() => cy.navigateTo('/quotes'));

  it('renders with a list of quotes', () => {
    cy.getByData('quotes-table').should('exist');
    cy.contains('Quote Estimates').should('exist');
    cy.contains('Quote').should('exist');
    cy.getByData('quotes-table').find('tbody').find('tr').should('have.length', 10);
    cy.contains('Named Quote').should('exist');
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

  it('back button navigates from template page back to create quote page', () => {
    cy.navigateTo('/quotes/create/template');
    cy.clickButton('Back');
    cy.contains('Quote Wizard').should('exist');
  });

  it('navigates correctly for mycrm users', () => {
    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(currentUser.get.mycrm);
      }),
    ]);

    cy.navigateTo('/tools');

    cy.contains('Tools').should('exist');
    cy.contains('Quote Tool').should('exist');

    cy.clickByData('quoteTool');

    cy.contains('Quote Estimates').should('exist');
    cy.contains('Tools').should('exist');

    cy.clickButton('Tools');

    cy.contains('Tools').should('exist');
    cy.contains('Quote Tool').should('exist');
  });
});
