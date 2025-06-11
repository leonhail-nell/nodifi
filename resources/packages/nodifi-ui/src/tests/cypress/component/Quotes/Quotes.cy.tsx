import { currentUser, loanCalculator } from '@cy/fixtures';
import { format } from 'date-fns';
import { http, HttpResponse } from 'msw';

describe('Quotes', () => {
  beforeEach(() => cy.navigateTo('/quotes'));

  it('renders with a list of quotes', () => {
    cy.getByData('quotes-table').should('exist');
    cy.contains('Quote').should('exist');
    cy.contains('Quote').should('exist');
    cy.getByData('quotes-table').find('tbody').find('tr').should('have.length', 25);
  });

  it('redirects to add quote page', () => {
    cy.getByData('page-quote-button').should('exist');
    cy.getByData('page-quote-button').click();
    cy.contains('Add Quote').should('exist');
    cy.contains('Loan Calculator').should('exist');
    cy.contains('Lender Comparison').should('exist');
  });

  it('redirects to create quotes page', () => {
    cy.getByData('page-quote-button').should('exist');
    cy.getByData('page-quote-button').click();
    cy.contains('Add Quote').should('exist');
    cy.contains('Loan Calculator').should('exist');
    cy.contains('Lender Comparison').should('exist');
    cy.clickByData('lenderComparisonQuote');
    cy.contains('Lender Comparison Wizard').should('exist');
    cy.contains('Add New Template').should('exist');
  });

  it('downloads csv file for loan calculator', () => {
    const downloadsFolder = Cypress.config('downloadsFolder');
    const fileName = `amortisation-schedule-${format(new Date(), 'dd_MM_yyyy')}.csv`;
    const csvBlob = new Blob(['Mock CSV Content'], { type: 'text/csv' });

    cy.getByData('page-quote-button').should('exist');
    cy.getByData('page-quote-button').click();
    cy.contains('Add Quote').should('exist');
    cy.contains('Loan Calculator').should('exist');
    cy.contains('Lender Comparison').should('exist');

    cy.contains('Loan Calculator').click();
    cy.contains('Configuration').should('exist');
    cy.contains('Amortisation Schedule').should('exist');

    cy.clickByData('primaryAction');
    cy.contains('Saved loan calculator').should('exist');

    cy.worker([
      http.get(`http://localhost/loan-calculators/${loanCalculator.get.id}/download`, () => {
        return new HttpResponse(csvBlob, {
          status: 200,
          headers: {
            'Content-Type': 'text/csv',
            'Content-Disposition': `attachment; filename="${fileName}"`,
          },
        });
      }),
    ]);

    cy.clickByData('exportCsv');

    const filePath = `${downloadsFolder}/${fileName}`;

    // ✅ Check if file exists after clicking download
    cy.readFile(filePath, 'binary', { timeout: 10000 }).should((buffer) => {
      expect(buffer.length).to.be.greaterThan(0);
    });
  });

  it('back button navigates from template page back to create quote page', () => {
    cy.navigateTo('/quotes/create/template');
    cy.clickButton('Back');
    cy.contains('New Lender Comparison Wizard').should('exist');
    cy.contains('Create a custom lender comparison.').should('exist');
  });

  it('navigates correctly for mycrm users', () => {
    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(currentUser.get.mycrm);
      }),
    ]);

    cy.navigateTo('/tools');

    cy.contains('Tools').should('exist');
    cy.contains('Quotes').should('exist');

    cy.clickByData('quoteTool');

    cy.contains('Quotes').should('exist');
    cy.contains('Tools').should('exist');

    cy.clickButton('Tools');

    cy.contains('Tools').should('exist');
    cy.contains('Quotes').should('exist');
  });
});
