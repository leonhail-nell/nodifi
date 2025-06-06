import { application, person } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Send Privacy Policy and Credit Guide & Quote', () => {
  beforeEach(() => cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`));

  it('can invite applicant to edit', () => {
    cy.contains('Individual Application').should('exist');
    cy.clickButton('Actions');
    cy.contains('Send Fact Find').click();

    cy.contains('Invite Applicant to Edit').should('exist');
    cy.contains('Email').should('exist');
    cy.autocomplete('email', ['test@gmail.co', 'test2@gmail.co']);
    cy.clickButton('Send Invite');

    cy.contains(' Sent fact find successfully!').should('exist');
  });

  it('should refetch recipients when modal is open', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/privacy-recipients`, () => {
        return HttpResponse.json([
          {
            id: '243858675221446656',
            name: 'Person 243858675221446656',
            firstName: null,
            lastName: null,
            email: null,
            mobile: '0423232326',
          },
        ]);
      }),
    ]);

    cy.clickButton('Actions');
    cy.contains('Send Fact Find').click();
    cy.getByName('email').click();
    cy.contains('Person 243858675221446656 - No Email Set').should('have.attr', 'aria-disabled', 'true');
    cy.get('body').click(0, 0);
    cy.clickButton('Cancel');

    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/people/${person.initial.id}`);
    cy.getByName('personalDetails.phone').clear().type('0423232326');
    cy.getByName('personalDetails.email').clear().type('test@gmail.co');
    cy.clickButton('Save & Exit');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/enablement/privacy-recipients`, () => {
        return HttpResponse.json([
          {
            id: '243858675221446656',
            name: 'test test',
            firstName: 'test',
            lastName: 'test',
            email: 'test@gmail.co',
            mobile: '0423232326',
          },
        ]);
      }),
    ]);

    cy.clickButton('Actions');
    cy.contains('Send Fact Find').click();
    cy.getByName('email').click();
    cy.contains('test test - test@gmail.co').should('exist');
  });
});
