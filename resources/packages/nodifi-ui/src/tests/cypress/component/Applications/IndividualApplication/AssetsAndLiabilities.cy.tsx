import { application, assetsAndLiabilities, person } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Assets and Liabilities', () => {
  it('can add an asset', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/assets-and-liabilities/${person.get.id}`);

    cy.getByData('page-loader').should('not.exist');

    cy.clickButton('Add');

    cy.wait(1000);

    cy.getByData('type-selector').within(() => {
      cy.contains('Asset').click({ force: true });
      cy.wait(500);
      cy.containsExact('Cash in Bank').click({ force: true });
      cy.wait(500);
      cy.containsExact('Business Account').click({ force: true });
    });

    cy.getByData('page-loader').should('not.exist');

    cy.contains('h2', 'Add Record').should('exist');
    cy.contains('Cash In Bank - Business Account').should('exist');
    cy.contains('Asset Details').should('exist');

    cy.getByName('value').clear().type('200000');
    cy.autocomplete('financialInstitution', ['Bank Of South Australia']);

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities`, () => {
        return HttpResponse.json(assetsAndLiabilities.get);
      }),
      http.post(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities/assets`, () => {
        return HttpResponse.json(assetsAndLiabilities.post);
      }),
    ]);

    cy.clickByData('primaryAction');

    cy.contains('Cash in Bank').should('exist');
    cy.clickByData('ExpandMoreOutlinedIcon');
    cy.contains('$200,000.00').should('exist');
    cy.contains('Bank Of South Australia').should('exist');
  });
});
