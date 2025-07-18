import { application } from '@cy/fixtures';

describe('Send Bank Statement Request', () => {
  it.only('shows bank statement menu', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.contains('Actions').should('exist');
    cy.clickButton('Actions');
    cy.contains('Bank Statements').click();
    cy.contains('Send Bank Statement Request').should('exist');
  });

  it('does not show bank statement menu', () => {
    application.get.applicationUserContext.isBankStatementsAvailable = false;

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.clickButton('Actions');
    cy.contains('Bank Statements').should('not.exist');
  });

  it('disabled bank statement menu', () => {
    application.get.applicationUserContext.isBankStatementsDisabled = true;

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.clickButton('Actions');
    cy.contains('Bank Statements').should('be.disabled');
  });

  it('show recipients in the menu', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.clickButton('Actions');
    cy.contains('Bank Statements').click();
    cy.clickByName('recipient');
    cy.contains('john.doe@test.com').should('exist');
    cy.contains('jenna.doe@test.com').should('exist');
  });

  it('shows privacy and existing access of selected recipient', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);
    cy.clickButton('Actions');
    cy.contains('Bank Statements').click();
    cy.clickByName('recipient');
    cy.contains('No valid privacy statement.').should('not.exist');
    cy.contains('Existing access').should('not.exist');
    cy.contains('john.doe@test.com').click();
    cy.contains('No valid privacy statement.').should('not.exist');
    cy.contains('Existing access').should('exist');

    cy.getByData('existing-access-radio-group').within(() => {
      cy.get('input').first().click();
    });

    cy.contains('No valid privacy statement.').should('exist');

    cy.contains('180 Days').should('have.attr', 'aria-pressed', 'true');
    cy.contains('Business Entity').should('not.exist');
    cy.contains('Re-Send Request').should('exist').should('be.disabled');
    cy.contains('I have manually received privacy consent for this request.').click();
    cy.contains('Re-Send Request').should('not.be.disabled');
  });
});
