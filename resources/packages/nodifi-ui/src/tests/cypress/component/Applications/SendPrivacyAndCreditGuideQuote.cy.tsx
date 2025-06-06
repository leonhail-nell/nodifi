import { application, person } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Send Privacy Policy and Credit Guide & Quote', () => {
  beforeEach(() => cy.navigateTo(`/v2/applications/${application.get.guid}/loan-details`));

  it('can send privacy policy and credit guide quote', () => {
    cy.contains('Individual Application').should('exist');
    cy.clickButton('Actions');
    cy.contains('Send Privacy and CG&Q').click();

    cy.contains('Send Privacy Policy and Credit Guide & Quote').should('exist');
    cy.contains('Select Person').should('exist');
    cy.getByData('person').click();
    cy.contains('test test - 0423 232 323').click();

    cy.contains('Active Link').should('exist');
    cy.contains('https://short-url.test/abc123');

    cy.clickButton('Send');

    cy.contains('Sent privacy policy and credit guide successfully!').should('exist');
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
            mobile: null,
          },
        ]);
      }),
    ]);

    cy.clickButton('Actions');
    cy.contains('Send Privacy and CG&Q').click();

    cy.getByData('person').click();
    cy.contains('Person 243858675221446656 - No First Name, Last Name, Email or Mobile Set').should(
      'have.attr',
      'aria-disabled',
      'true'
    );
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
    cy.contains('Send Privacy and CG&Q').click();
    cy.getByData('person').click();
    cy.contains('test test - 0423 232 326').should('exist');
  });
});
