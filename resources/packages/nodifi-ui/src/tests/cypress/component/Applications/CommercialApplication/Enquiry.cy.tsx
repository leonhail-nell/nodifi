import { application, enquiry, entities, primaryEntity } from '@cy/fixtures';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@nodifi/types';
import { HttpResponse, http } from 'msw';
import { entityTypeOptions } from '../../../../../constants';

describe('Enquiry', () => {
  it('can add a primary entity', () => {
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

    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/enquiry`);

    cy.getByData('page-loader').should('not.exist');

    cy.letItCook();

    cy.getByData('page-borrower-button-change').should('not.exist');
    cy.getByData('page-borrower-button-set').should('exist').click({ force: true });

    cy.getByData('page-loader').should('not.exist');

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
  });

  it('can add a primary entity with trust type set', () => {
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

    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/enquiry`);

    cy.getByData('page-loader').should('not.exist');

    cy.letItCook();

    cy.getByData('page-borrower-button-change').should('not.exist');
    cy.getByData('page-borrower-button-set').should('exist').click({ force: true });

    cy.getByData('page-loader').should('not.exist');

    cy.contains('Add Primary Entity');
    cy.autocomplete('entityType', [entityTypeOptions[2]]);

    // Select Discretionary Trust.
    cy.getByName('trustType').should('have.value', '');
    cy.autocomplete('trustType', ['Discretionary Trust']);
    cy.getByName('trustType').should('have.value', 'Discretionary Trust');

    // Clear Trust.
    cy.getByName('trustType').parent().find('[aria-label="Clear"]').realHover().click();
    cy.getByName('trustType').should('have.value', '');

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
  });
});
