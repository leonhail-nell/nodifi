import { application, applicationQuote, calculator } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

describe('Application Quotes', () => {
  it('can render applications quotes page', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/quotes`);
    cy.getByData('quotes-table').should('exist');
  });

  it('can create loan calculator', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/quotes`, () => {
        return HttpResponse.json(applicationQuote.get.quotes);
      }),
      http.post(`http://localhost/applications/${application.get.guid}/enablement/quotes`, () => {
        return HttpResponse.json(applicationQuote.get.loanCalculator);
      }),
      http.get(
        `http://localhost/applications/${application.get.guid}/enablement/quotes/${applicationQuote.get.loanCalculator.id}`,
        () => {
          return HttpResponse.json(applicationQuote.get.loanCalculator);
        }
      ),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/quotes`);
    cy.getByData('AddApplicationQuotes').click();

    cy.contains('Add Quote').should('exist');
    cy.contains('Loan Calculator').should('exist');
    cy.contains('Lender Comparison').should('exist');
    cy.contains('Loan Calculator').click();

    cy.contains('Configuration').should('exist');
    cy.contains('Repayment Schedule').should('exist');
    cy.contains('Notes').should('exist');

    cy.contains('Name').should('exist');
    cy.contains('Product').should('exist');
    cy.contains('Funding Requirements').should('exist');
    cy.contains('Term').should('exist');
    cy.contains('Balloon').should('exist');
    cy.contains('Fees and Requirements').should('exist');
    cy.contains('Summary').should('exist');
  });

  it('can calculate cost of goods ex gst and inc gst for rental operating lease', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/quotes`, () => {
        return HttpResponse.json(applicationQuote.get.quotes);
      }),
      http.post(`http://localhost/applications/${application.get.guid}/enablement/quotes`, () => {
        return HttpResponse.json(applicationQuote.get.loanCalculator);
      }),
      http.get(
        `http://localhost/applications/${application.get.guid}/enablement/quotes/${applicationQuote.get.loanCalculator.id}`,
        () => {
          return HttpResponse.json(applicationQuote.get.loanCalculator);
        }
      ),
      http.get(
        `http://localhost/calculators/${application.get.guid}/structured-payments/${applicationQuote.get.loanCalculator.id}`,
        () => {
          return HttpResponse.json({
            ...calculator.get.amortisation,
            ...{ input: { ...calculator.get.amortisation.input, type: 'rental-operating-lease' } },
          });
        }
      ),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/quotes`);
    cy.getByData('AddApplicationQuotes').click();
    cy.contains('Loan Calculator').click();

    cy.contains('Configuration').should('exist');
    cy.contains('Repayment Schedule').should('exist');
    cy.contains('Notes').should('exist');

    cy.getByName('purchaseAmountExGst').clear().type('12303');
    cy.getByName('purchaseAmount').click().should('have.value', '13,533.30');
    cy.getByName('purchaseAmount').clear().type('3444');
    cy.getByName('purchaseAmountExGst').click().should('have.value', '3,130.91');
  });
});
