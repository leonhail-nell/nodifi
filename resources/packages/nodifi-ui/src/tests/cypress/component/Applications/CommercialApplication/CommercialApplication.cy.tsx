import { ApplicationErrorBoundary } from '@/components';
import { entityTypeOptions } from '@/constants';
import { NavigationProvider } from '@/providers';
import { ApplicationLoader, commercialLendingRoutes } from '@/routes';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@/types/enums';
import { application, enquiry, entities, lenders, primaryEntity, roleTree } from '@cy/fixtures';
import { orderBy } from 'lodash';
import { HttpResponse, http } from 'msw';

describe('Commercial application', () => {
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
                ...commercialLendingRoutes(),
              ],
            },
          ],
        },
      ],
      initialRoute: `/v2/applications/${application.get.guid}/commercial/enquiry`,
    });
  });

  it.only('can complete a commercial application', () => {
    // STEP: ENQUIRY STEP
    const commercialRoleContacts = orderBy(enquiry.get.keyContacts, 'commercialRole', 'asc');
    const personalDetailsContacts = orderBy(enquiry.get.keyContacts, 'personalDetails.fullName', 'asc');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialLending,
          applicantType: NodifiEnumApplicantType.Business,
          applicationFormType: EnumsApplicationsApplicationFormType.Commercial,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unknown,
          },
        });
      }),
    ]);

    cy.getByData('key-contacts-table').within(() => {
      cy.get('tbody')
        .find('tr')
        .should('have.length', enquiry.get.keyContacts?.length)
        .each(($row, index) => {
          cy.wrap($row).should('contain', personalDetailsContacts?.[index]?.personalDetails.fullName);
        });
    });
    cy.getByData('key-contacts-table').contains('Role').click();
    cy.getByData('key-contacts-table').within(() => {
      cy.get('tbody')
        .find('tr')
        .should('have.length', enquiry.get.keyContacts?.length)
        .each(($row, index) => {
          cy.wrap($row).should('contain', commercialRoleContacts?.[index]?.commercialRole);
        });
    });

    cy.getByData('key-contacts-table').within(() => {
      cy.get('tbody').find('tr').should('have.length', 2);

      cy.get('tbody').find('tr').last().find('td').should('have.length', 5).last().click();
    });

    cy.contains('Edit');
    cy.contains('Delete');
    cy.contains('Delete').click();
    cy.contains('Delete Key Contact');
    cy.contains(
      `Are you sure you want to delete the key contact ${enquiry.get.keyContacts.at(0)?.personalDetails.fullName}?`
    );
    cy.clickButton('Cancel');

    cy.getByData('page-borrower-button-change').should('not.exist');
    cy.getByData('page-borrower-button-set').should('exist').click();
    cy.contains('Add Primary Entity');
    cy.autocomplete('entityType', [entityTypeOptions[0]]);

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/enquiry`, () => {
        return HttpResponse.json({ ...enquiry.get, primaryBorrower: primaryEntity.get });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/enquiry/commercial-entities`, () => {
        return HttpResponse.json([entities.get.commercialEntity]);
      }),
    ]);
    cy.clickByData('primaryAction');

    cy.getByData('page-borrower-button-set').should('not.exist');
    cy.getByData('page-borrower-button-change').should('exist').contains('Change').click();
    cy.getByData('entity-search-drawer').should('exist').contains('Change Primary Entity');
    cy.clickButton('Cancel');

    cy.getByData('entity-search-drawer').should('not.exist');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/enquiry`, () => {
        return HttpResponse.json({
          ...enquiry.get,
          primaryBorrower: {
            ...primaryEntity.get,
            name: 'The Pumpkin Farm',
            legalEntityName: 'The Pumpkin Farm',
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/enquiry/business/*`, () => {
        return HttpResponse.json(entities.get.commercialEntity);
      }),
    ]);

    cy.getByData('page-borrower-button-edit').should('exist').click();
    cy.contains('Edit Primary Entity');
    cy.getByName('legalEntityName').clear().type('The Pumpkin Farm');

    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/enquiry`, () => {
        return HttpResponse.json({
          ...enquiry.get,
          primaryBorrower: {
            ...primaryEntity.get,
            name: 'The Pumpkin Farm',
            legalEntityName: 'The Pumpkin Farm',
          },
        });
      }),
      http.get(`http://localhost/applications/${application.get.guid}/forms/enquiry/business/*`, () => {
        return HttpResponse.json({
          ...entities.get.commercialEntity,
          name: 'The Pumpkin Farm',
          legalEntityName: 'The Pumpkin Farm',
        });
      }),
      http.patch(`http://localhost/applications/${application.get.guid}/forms/enquiry/business/*`, () => {
        return HttpResponse.json({
          ...entities.get.commercialEntity,
          name: 'The Pumpkin Farm',
          legalEntityName: 'The Pumpkin Farm',
        });
      }),
    ]);

    cy.clickByData('primaryAction');
    cy.contains('The Pumpkin Farm').should('exist');

    cy.getByName('questionBlock.numberOfEmployees').should('exist').type('bannanan^~54asdasd3$%.21');

    cy.getByName('questionBlock.numberOfEmployees').should('have.value', '54,321');

    cy.getByData('primaryBank-container')
      .should('exist')
      .within(() => {
        cy.getByData('InfoOutlinedIcon').trigger('mouseover');
      });

    cy.clock()
      .tick(1000)
      .get('div.MuiTooltip-tooltip')
      .contains('Nominate the lender(s) where the client has their main business trading accounts and facilities.');

    cy.autocomplete('lendersBanking.primaryBank', ['ANZ']);
    cy.getByName('lendersBanking.primaryBank').should('have.value', 'ANZ');
    cy.getByName('lendersBanking.primaryBank').should('have.value', 'ANZ');
    cy.getByName('lendersBanking.primaryBank').clear().type('Custom Primary Bank{enter}');
    cy.getByName('lendersBanking.primaryBank').should('have.value', 'Custom Primary Bank');

    const lenderOptions = lenders.get.map((lender) => ({ label: lender.name, value: lender.name }));
    cy.autocomplete('lendersBanking.otherLenders', [lenderOptions[1], lenderOptions[2], lenderOptions[3]] as {
      label: string;
      value: string;
    }[]);

    cy.getByData('otherLenders-container')
      .children()
      .eq(1)
      .children()
      .find('div.MuiChip-root')
      .should('have.length', 3);

    for (let i = 0; i < 3; i++) {
      cy.getByName('lendersBanking.otherLenders').type(`Custom Lender ${i}{enter}`);
    }

    cy.getByData('otherLenders-container')
      .children()
      .eq(1)
      .children()
      .find('div.MuiChip-root')
      .should('have.length', 6);

    cy.clickByData('primaryAction');

    // STEP: DISCOVERY STEP
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
        return HttpResponse.json(roleTree.get);
      }),
    ]);
  });
});
