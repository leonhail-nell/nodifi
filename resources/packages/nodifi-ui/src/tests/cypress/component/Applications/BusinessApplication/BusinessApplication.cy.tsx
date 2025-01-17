import { ApplicationErrorBoundary } from '@/components';
import { referenceTypes } from '@/constants';
import { NavigationProvider } from '@/providers';
import { ApplicationLoader, businessApplicationRoutes } from '@/routes';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@/types/enums';
import { application, references, roleTree } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Business application', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: () => [
        {
          path: `v2/applications/:application`,
          errorElement: <ApplicationErrorBoundary />,
          children: [
            {
              element: <NavigationProvider />,
              children: [
                {
                  index: true,
                  element: <ApplicationLoader />,
                },
                ...businessApplicationRoutes(),
              ],
            },
          ],
        },
      ],
      initialRoute: `/v2/applications/${application.get.guid}/business/entity-structure`,
    });
  });

  it.only('can complete a business application', () => {
    // STEP: ENTITY STRUCTURE STEP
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

    cy.contains('h6', 'Primary Entity').should('exist');

    // STEP: REFERENCES STEP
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
      cy.clickButton('Reference');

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
