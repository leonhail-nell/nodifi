import { application, creditPaper } from '@cy/fixtures';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@nodifi/types';
import { HttpResponse, http } from 'msw';

describe('Content Page', () => {
  beforeEach(() => {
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
  });

  it('can fill out the cover page form', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/credit-papers/${creditPaper.get.id}/edit`);

    const toggleVisibility = () =>
      cy.getByData('credit-paper-content-section-cover-page').within(() => {
        cy.clickByData('credit-paper-content-section-visibility');
      });

    const toggleExpanded = () =>
      cy.getByData('credit-paper-content-section-cover-page').within(() => {
        cy.clickByData('credit-paper-content-section-accordion-summary');
      });

    cy.getByName('coverPage.title').should('be.visible');
    cy.getByName('coverPage.subtitle').should('be.visible');
    cy.getByName('coverPage.documentColour').should('be.visible');

    toggleVisibility();

    cy.getByName('coverPage.title').should('not.be.visible');
    cy.getByName('coverPage.subtitle').should('not.be.visible');
    cy.getByName('coverPage.documentColour').should('not.be.visible');

    toggleVisibility();

    cy.getByName('coverPage.title').should('be.visible');
    cy.getByName('coverPage.subtitle').should('be.visible');
    cy.getByName('coverPage.documentColour').should('be.visible');

    toggleExpanded();

    cy.getByName('coverPage.title').should('not.be.visible');
    cy.getByName('coverPage.subtitle').should('not.be.visible');
    cy.getByName('coverPage.documentColour').should('not.be.visible');

    toggleExpanded();

    cy.getByName('coverPage.title').should('be.visible');
    cy.getByName('coverPage.subtitle').should('be.visible');
    cy.getByName('coverPage.documentColour').should('be.visible');
  });
});
