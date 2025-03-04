import { entityTypeOptions } from '@/constants';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@/types/enums';
import { application, enquiry, entities, primaryEntity } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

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

    // Discretionary Trust is preselected
    cy.getByName('trustType').should('have.value', 'Discretionary Trust');

    // Clear the auto complete
    cy.getByName('trustType').parent().find('[aria-label="Clear"]').realHover().click();

    // Trust type is required when entity type is trust
    cy.contains('Trust type is required').should('exist');

    cy.autocomplete('trustType', ['Trust - Other']);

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
