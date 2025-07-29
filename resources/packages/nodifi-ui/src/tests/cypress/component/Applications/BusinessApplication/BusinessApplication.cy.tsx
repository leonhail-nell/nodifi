import { application, references, roleTree } from '@cy/fixtures';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@nodifi/types';
import { HttpResponse, http } from 'msw';
import { referenceTypes } from '../../../../../constants';

describe('Business application', () => {
  beforeEach(() => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialCompany,
          applicantType: NodifiEnumApplicantType.Business,
          applicationFormType: EnumsApplicationsApplicationFormType.Business,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.AssetFinance,
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
    ]);
  });

  it('can complete the entity structure step', () => {
    // STEP: ENTITY STRUCTURE STEP
    cy.navigateTo(`/v2/applications/${application.get.guid}/business/entity-structure`);

    cy.contains('h6', 'Primary Entity').should('exist');
  });

  it('can navigate between nodes in the entity structure step', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/business/entity-structure`);

    cy.getByData('rf__node-267795914533191680').should('exist');
    cy.getByData('rf__node-267795914533191680').click();
    cy.wait(500);

    cy.contains('Details').should('exist');
    cy.contains('Income').should('exist');
    cy.contains('Assets & Liabilities').should('exist');

    cy.contains('Income').click();
    cy.clickByData('node-267795914533191680');
    cy.getByData('rf__node-267795914533191680').should('exist');

    cy.getByData('rf__node-267795914533191680').click();
    cy.wait(500);
    cy.contains('Details').should('exist');
    cy.contains('Details').click();
    cy.clickByData('node-267795914533191680');
    cy.getByData('rf__node-267795914533191680').should('exist');
  });

  it('can complete the references step', () => {
    // STEP: REFERENCES STEP
    cy.navigateTo(`/v2/applications/${application.get.guid}/business/references`);

    cy.contains('p', 'References').click();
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

    cy.getByData('references-table').should('exist');
    cy.getByData('references-table').find('tbody').find('tr').should('have.length', 1);

    cy.clickByData('page-reference-button');

    for (const referenceType of referenceTypes) {
      cy.getByData('type-selector').within(() => {
        cy.contains(referenceType.label).should('exist');
        cy.contains(referenceType.label).click();
      });

      cy.contains(`Add ${referenceType.label} Reference`).should('exist');
      cy.clickByData('NavigationBackButton');

      cy.getByData('type-selector').within(() => {
        cy.contains(referenceType.label).should('exist');
        cy.contains(referenceType.label).click();
      });

      cy.contains(`Add ${referenceType.label} Reference`).should('exist');
      cy.clickByData('secondaryAction');
      cy.clickButton('Reference');
    }

    cy.resetWorker();

    cy.contains('Accountant').click();
    cy.getByName('relationship').should('exist').should('be.disabled');
    cy.getByName('businessName').should('exist');
    cy.getByName('businessName').clear().type('Pumpkin Farm');
    cy.getByName('name').clear().type('Bob Pumpkin');
    cy.getByName('phone').clear().type('0411111111');
    cy.getByName('email').clear().type('b.pumpkin@pumpkins.com');

    addAddress();

    cy.clickByData('primaryAction');

    cy.getByData('references-table').within(() => {
      cy.contains('Accountant').should('exist');
      cy.contains('Bob Pumpkin').should('exist');
      cy.contains('0411 111 111').should('exist');
      cy.contains('Pumpkin Farm').should('exist');
      cy.contains('b.pumpkin@pumpkins.com').should('exist');
    });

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
