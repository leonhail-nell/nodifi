import { application } from '@cy/fixtures';

describe('Send Broker Acknowledgement', () => {
  it('can send broker acknowledgement', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);

    cy.clickButton('More');
    cy.contains('Send Broker Acknowledgement').click();

    cy.contains('Send Broker Acknowledgement').should('exist');
    cy.contains('Select Person').should('exist');
    cy.getByData('person').click();
    cy.contains('Test User - 0404 040 404').click();
    cy.clickButton('Send');
  });
});
