import { application, loanDetails, roleTree } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Loan Details ', () => {
  it('shows loan calculator page', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          status: 'Draft',
          stage: 'Active',
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/loan-details`, () => {
        return HttpResponse.json({
          ...loanDetails.get,
        });
      }),
    ]);

    cy.contains('Loan Calculator').should('exist');
    cy.clickButton('Loan Calculator');

    cy.contains('Application Summary').should('exist');
    cy.contains('h2', 'Loan Calculator').should('exist');
  });

  it('shows loan details page', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          status: 'Draft',
          stage: 'Active',
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/loan-details`, () => {
        return HttpResponse.json({
          ...loanDetails.get,
        });
      }),
    ]);

    cy.contains('h3', 'Funding Position').should('exist');
    cy.contains('th', 'Requirements').should('exist');
    cy.contains('th', 'Fees and Insurance').should('exist');
    cy.contains('td', 'Sale Type').should('exist');
    cy.contains('td', 'Purchase Price').should('exist');
    cy.contains('td', 'Deposit').should('exist');
    cy.contains('td', 'Trade in Amount').should('exist');
    cy.contains('td', 'Payout Amount').should('exist');
    cy.contains('td', 'Financed Policies').should('exist');
    cy.contains('td', 'Required Loan Amount').should('exist');
    cy.contains('td', 'Upfront Policies').should('exist');
  });

  it('hides funding position requirements for unsecured product type', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          status: 'Draft',
          stage: 'Active',
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/loan-details`, () => {
        return HttpResponse.json({
          ...loanDetails.get,
          productType: 'personal-loan',
          fundingRequirementsData: null,
        });
      }),
    ]);

    cy.contains('h3', 'Funding Position').should('exist');
    cy.contains('th', 'Requirements').should('not.exist');
    cy.contains('td', 'Sale Type').should('not.exist');
    cy.contains('td', 'Purchase Price').should('not.exist');
    cy.contains('td', 'Deposit').should('not.exist');
    cy.contains('td', 'Trade in Amount').should('not.exist');
    cy.contains('td', 'Payout Amount').should('not.exist');
    cy.contains('td', 'Financed Policies').should('not.exist');
    cy.contains('td', 'Required Loan Amount').should('not.exist');
    cy.contains('td', 'Upfront Policies').should('not.exist');
  });

  it('hides payout details section and drawer', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          status: 'Draft',
          stage: 'Active',
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/loan-details`, () => {
        return HttpResponse.json({
          ...loanDetails.get,
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/payout-details`, () => {
        return HttpResponse.json({
          payoutQuote: null,
          actualPayoutAmount: null,
          payoutExpiry: null,
          actualPayoutDate: null,
        });
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);

    cy.contains('Payout Details').should('not.exist');
    cy.contains('Loan Payout').should('not.exist');
  });

  it('shows payout details section and drawer', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          status: 'Closed - Won',
          stage: 'Closed Won',
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/loan-details`, () => {
        return HttpResponse.json({
          ...loanDetails.get,
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/enablement/payout-details`, () => {
        return HttpResponse.json({
          payoutQuote: {
            value: '1200.00',
            currency: '$1,200.00',
          },
          actualPayoutAmount: {
            value: '1200.00',
            currency: '$1,200.00',
          },
          payoutExpiry: '2025-02-06',
          actualPayoutDate: '2030-02-25',
        });
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);

    cy.contains('Payout Details').should('exist');
    cy.clickButton('Loan Payout');
    cy.contains('h3', 'Edit Payout Details').should('exist');

    cy.getByName('quotedPayoutAmount').clear().type('3000');
    cy.getByName('quotedPayoutExpiryDate').clear().type('01/01/2025');
    cy.getByName('actualPayoutAmount').clear().type('4000');
    cy.getByName('actualPayoutDate').clear().type('01/01/2030');

    cy.clickButton('Save');

    cy.contains('h3', 'Edit Payout Details').should('not.exist');
  });
});
