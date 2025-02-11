import { referralHubAgreement } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

describe('Create Referral Hub Agreement', () => {
  it('shows the default agreement fees if no agreement previously created with can be executed', () => {
    cy.navigateTo(`/marketplace/${referralHubAgreement.default.hub.id}/agreement`);

    cy.worker([
      http.get('http://localhost/referral-hubs/:id/agreement', () => {
        return HttpResponse.json(referralHubAgreement.default);
      }),
    ]);

    cy.contains('h2', 'Manage Referral Agreement').should('exist');
    cy.contains('h3', referralHubAgreement.default.hub.name).should('exist');

    cy.scrollTo('bottom');
    cy.contains('h4', 'Execute as an Agreement').should('exist');
    cy.checkboxByName('accept', []).should('exist').click();
    cy.clickButton('Accept Agreement');

    cy.contains(
      'h4',
      `Your referral agreement with ${referralHubAgreement.get.activeAgreement.hub.name} has been activated.`
    ).should('exist');
  });

  it('shows the current active agreement is it exists', () => {
    cy.navigateTo(`/marketplace/${referralHubAgreement.get.activeAgreement.hub.id}/agreement`);

    cy.contains('h2', 'Manage Referral Agreement').should('exist');
    cy.contains('h3', referralHubAgreement.get.activeAgreement.hub.name).should('exist');
    cy.contains('span', 'Agreement Active').should('exist');

    cy.scrollTo('bottom');
    cy.contains('h4', 'Execute as an Agreement').should('exist');
    cy.getByName('accept').should('not.exist');
    cy.contains('p', `(${referralHubAgreement.get.activeAgreement.agreement.executedBy.email})`).should('exist');
  });

  it('shows the current hub agreement details and rates when user has a terminated one', () => {
    cy.navigateTo(`/marketplace/${referralHubAgreement.get.terminatedAgreement.hub.id}/agreement`);

    cy.worker([
      http.get('http://localhost/referral-hubs/:id/agreement', () => {
        return HttpResponse.json(referralHubAgreement.get.terminatedAgreement);
      }),
    ]);

    cy.contains('h2', 'Manage Referral Agreement').should('exist');
    cy.contains('h3', referralHubAgreement.get.terminatedAgreement.hub.name).should('exist');
    cy.contains('span', 'Agreement Terminated').should('not.exist');

    cy.contains('h6', 'Personal Loan').should('exist');
    cy.contains('h6', 'Commercial Asset').should('exist');
    cy.contains('h6', 'Consumer Asset').should('exist');
    cy.contains('h6', 'Business Funding').should('exist');
    cy.contains('p', '2% of upfront revenue up to $ 1,000').should('not.exist');
    cy.contains('p', '$ 0 - $ 24,000').should('exist');

    cy.scrollTo('bottom');
    cy.contains('h4', 'Execute as an Agreement').should('exist');
    cy.checkboxByName('accept', []).should('exist').click();
    cy.clickButton('Accept Agreement');

    cy.contains(
      'h4',
      `Your referral agreement with ${referralHubAgreement.get.terminatedAgreement.hub.name} has been activated.`
    ).should('exist');
  });
});
