import { application, references } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('References', () => {
  beforeEach(() => cy.navigateTo(`/v2/applications/${application.get.guid}/individual/references`));

  it('can add a reference', () => {
    const addAddress = () => {
      cy.contains('Show Manual Address').click();
      cy.getByName('address.streetNumber').clear().type('14');
      cy.getByName('address.streetName').clear().type('Lightsview');
      cy.getByName('address.streetType').clear().type('Avenue');
      cy.getByName('address.suburb').clear().type('Lightsview');
      cy.getByName('address.state').clear().type('South Australia');
      cy.getByName('address.postcode').clear().type('5085');
    };

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/references`, () => {
        return HttpResponse.json(references.initial);
      }),
    ]);

    cy.getByData('page-loader').should('not.exist');

    cy.clickButton('Reference');

    cy.contains('Accountant').click();
    cy.getByName('relationship').should('exist').should('be.disabled');
    cy.getByName('businessName').should('exist');
    cy.getByName('businessName').clear().type('Pumpkin Farm');
    cy.getByName('name').clear().type('Bob Pumpkin');
    cy.getByName('phone').clear().type('0411111111');
    cy.getByName('email').clear().type('b.pumpkin@pumpkins.com');

    addAddress();

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/references`, () => {
        return HttpResponse.json([references.get.at(0)]);
      }),
    ]);

    cy.clickByData('primaryAction');

    cy.getByData('references-table').within(() => {
      cy.contains('Accountant').should('exist');
      cy.contains('Bob Pumpkin').should('exist');
      cy.contains('0411 111 111').should('exist');
      cy.contains('Pumpkin Farm').should('exist');
      cy.contains('b.pumpkin@pumpkins.com').should('exist');
    });
  });

  it('can add reference and reset form for new entry', () => {
    const addAddress = () => {
      cy.contains('Show Manual Address').click();
      cy.getByName('address.streetNumber').clear().type('14');
      cy.getByName('address.streetName').clear().type('Lightsview');
      cy.getByName('address.streetType').clear().type('Avenue');
      cy.getByName('address.suburb').clear().type('Lightsview');
      cy.getByName('address.state').clear().type('South Australia');
      cy.getByName('address.postcode').clear().type('5085');
    };

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/references`, () => {
        return HttpResponse.json(references.initial);
      }),
    ]);

    cy.getByData('page-loader').should('not.exist');

    cy.clickButton('Reference');

    cy.contains('Accountant').click();
    cy.getByName('relationship').should('exist').should('be.disabled');
    cy.getByName('businessName').should('exist');
    cy.getByName('businessName').clear().type('Pumpkin Farm');
    cy.getByName('name').clear().type('Bob Pumpkin');
    cy.getByName('phone').clear().type('0411111111');
    cy.getByName('email').clear().type('b.pumpkin@pumpkins.com');

    addAddress();

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/references`, () => {
        return HttpResponse.json([references.get.at(0)]);
      }),
    ]);

    cy.clickByData('quaternaryAction');

    cy.contains('Successfully reference added').should('exist');
    cy.getByData('references-table').should('not.exist');

    cy.contains('Add Reference').should('exist');
    cy.contains('Accountant').should('exist');
    cy.contains('Business').should('exist');
    cy.contains('Landlord').should('exist');
    cy.contains('Personal').should('exist');
  });

  it('can edit a reference', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/references`, () => {
        return HttpResponse.json([references.get.at(0)]);
      }),
    ]);

    cy.getByData('references-table').find('tbody').find('tr').eq(0).find('button').click();
    cy.contains('p', 'Edit').click();

    cy.getByName('relationship').should('exist').should('be.disabled');
    cy.getByName('businessName').should('exist');
    cy.getByName('businessName').clear().type('Pumpkin Farm Edit');
    cy.getByName('name').clear().type('Bob Pumpkin Edit');
    cy.getByName('phone').clear().type('0411111123');
    cy.getByName('email').clear().type('b.pumpkin@edit.com');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/references`, () => {
        const updatedReferences = [
          {
            ...references.get.at(0),
            id: '253847796460273664',
            businessName: 'Pumpkin Farm Edit',
            name: 'Bob Pumpkin Edit',
            phone: '0411111123',
            email: 'b.pumpkin@edit.com',
          },
          ...references.get.slice(1),
        ];

        return HttpResponse.json(updatedReferences);
      }),
    ]);

    cy.clickByData('primaryAction');

    cy.getByData('references-table').within(() => {
      cy.contains('Accountant').should('exist');
      cy.contains('Bob Pumpkin Edit').should('exist');
      cy.contains('0411 111 123').should('exist');
      cy.contains('Pumpkin Farm Edit').should('exist');
      cy.contains('b.pumpkin@edit.com').should('exist');
    });
  });

  it('can edit reference and redirect to add form for new entry', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/references`, () => {
        return HttpResponse.json([references.get.at(0)]);
      }),
    ]);

    cy.getByData('references-table').find('tbody').find('tr').eq(0).find('button').click();
    cy.contains('p', 'Edit').click();

    cy.getByName('relationship').should('exist').should('be.disabled');
    cy.getByName('businessName').should('exist');
    cy.getByName('businessName').clear().type('Pumpkin Farm Edit');
    cy.getByName('name').clear().type('Bob Pumpkin Edit');
    cy.getByName('phone').clear().type('0411111123');
    cy.getByName('email').clear().type('b.pumpkin@edit.com');

    cy.clickByData('quaternaryAction');
    cy.contains('Successfully reference updated').should('exist');

    cy.contains('Add Reference').should('exist');
    cy.contains('Accountant').should('exist');
    cy.contains('Business').should('exist');
    cy.contains('Landlord').should('exist');
    cy.contains('Personal').should('exist');
  });

  it('can delete a reference', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/references`, () => {
        return HttpResponse.json([references.get.at(0)]);
      }),
    ]);

    cy.getByData('references-table').find('tbody').find('tr').eq(0).find('button').click();
    cy.contains('Delete').click();
    cy.contains('Delete Reference?').should('exist');
    cy.clickButton('Cancel');
    cy.contains('Delete Reference?').should('not.exist');
    cy.getByData('references-table').find('tbody').find('tr').eq(0).find('button').click();

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/references`, () => {
        return HttpResponse.json([]);
      }),
    ]);

    cy.contains('Delete').click();
    cy.clickButton('Delete');
    cy.contains('Delete Reference?').should('not.exist');
    cy.contains('No references found').should('exist');
  });
});
