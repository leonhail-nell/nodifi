import { application, applicationQuote, quotes } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Lender Comparison', () => {
  it('can create a lender comparison and view quote details retrieved in preference drawer', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/quotes`, () => {
        return HttpResponse.json(applicationQuote.get.quotes);
      }),
      http.post(`http://localhost/applications/${application.get.guid}/enablement/quotes`, () => {
        return HttpResponse.json(applicationQuote.get.lenderComparison);
      }),
      http.get(
        `http://localhost/applications/${application.get.guid}/enablement/quotes/${applicationQuote.get.lenderComparison.id}`,
        () => {
          return HttpResponse.json(applicationQuote.get.lenderComparison);
        }
      ),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/quotes`);

    cy.clickButton('Quote');
    cy.contains('Lender Comparison').should('exist').click();

    cy.getByData('quote-results-table').should('exist').find('tbody > tr').first().click();

    const selectedQuote = quotes.get.quote.results.at(0);

    cy.contains('td', 'Repayments (inc AKF)')
      .should('exist')
      .siblings()
      .should('have.text', selectedQuote?.monthlyPayment.currency);

    cy.contains('td', 'Total Amount Financed')
      .should('exist')
      .siblings()
      .should('have.text', selectedQuote?.amountFinanced.currency);

    cy.contains('td', 'Loan Term')
      .should('exist')
      .siblings()
      .should('have.text', `${selectedQuote?.termInMonths} Months`);

    cy.contains('td', 'Balloon').should('exist').siblings().should('have.text', selectedQuote?.balloon.currency);

    cy.contains('td', 'Customer Rate').should('exist').siblings().should('contain.text', selectedQuote?.customerRate);

    cy.contains('td', 'Base Rate').should('exist').siblings().should('contain.text', selectedQuote?.interestRate);

    cy.contains('td', 'Brokerage Inc GST')
      .should('exist')
      .siblings()
      .should('have.text', selectedQuote?.commission?.currency);

    cy.contains('td', 'Monthly Account Keeping (AKF)')
      .should('exist')
      .siblings()
      .should('have.text', selectedQuote?.originationFee?.currency);

    cy.contains('td', 'PPSR Fee').should('exist').siblings().should('have.text', selectedQuote?.ppsrFee?.currency);
    cy.contains('td', 'Total Commission')
      .should('exist')
      .siblings()
      .should('have.text', selectedQuote?.totalCommission?.currency);
  });

  it('can view lender knowledge drawer', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/quotes`, () => {
        return HttpResponse.json(applicationQuote.get.quotes);
      }),
      http.post(`http://localhost/applications/${application.get.guid}/enablement/quotes`, () => {
        return HttpResponse.json(applicationQuote.get.lenderComparison);
      }),
      http.get(
        `http://localhost/applications/${application.get.guid}/enablement/quotes/${applicationQuote.get.lenderComparison.id}`,
        () => {
          return HttpResponse.json(applicationQuote.get.lenderComparison);
        }
      ),
    ]);

    cy.wait(500);

    cy.navigateTo(`/v2/applications/${application.get.guid}/quotes`);

    cy.getByData('quotes-table').should('exist').find('tbody > tr').first().click();

    cy.wait(500);

    cy.getByData('knowledge-button-0').scrollIntoView().click({ force: true });
    cy.contains('Lender Knowledge').should('exist');
  });
});
