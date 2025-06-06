import { application, currentUser } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Send Broker Acknowledgement', () => {
  it('can send broker acknowledgement', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: 'Commercial - Sole Trader',
          isCommercial: true,
        });
      }),
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.initial,
          user: {
            ...currentUser.initial.user,
            defaultGroup: {
              ...currentUser.initial.user.defaultGroup,
              showBrokerAcknowledgement: true,
            },
          },
        });
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`);

    cy.clickButton('Actions');
    cy.contains('Send Broker Acknowledgement').click();

    cy.contains('Send Broker Acknowledgement').should('exist');
    cy.contains('Select Person').should('exist');
    cy.getByData('person').click();
    cy.contains('Test User - 0404 040 404').click();

    cy.contains('Active Link').should('exist');
    cy.contains('https://short-url.test/abc123');

    cy.clickButton('Send');
  });
});
