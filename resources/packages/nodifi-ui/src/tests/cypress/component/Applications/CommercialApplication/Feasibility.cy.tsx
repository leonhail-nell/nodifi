import { application, statementOfPosition } from '@cy/fixtures';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@nodifi/types';
import { HttpResponse, http } from 'msw';

describe('Feasibility', () => {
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

  it('can load and add new rows on a statement of position from the feasibility page', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/feasibility`);
    cy.contains('Feasibility').should('exist');
    cy.contains('Statement Of Position').click();

    cy.contains('Statement Of Position').should('exist');
    cy.contains(`Net Position: ${statementOfPosition.output.initial.netPosition.currency}`).should('exist');
    cy.autocomplete('input.parties', ['Jane Smith']);
    cy.contains('Jane Smith').should('exist');
    cy.getByName('input.description').type(' now with more details');

    cy.getByData('cashInBankTable').within(() => {
      cy.clickButton('Add');
      cy.clickButton('Add');
      cy.clickButton('Add');

      cy.get('tbody>tr').should('have.length', 5);
    });
  });

  it.only('will prompt the user to add asset and liabilities if the selected person have some set', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/feasibility`);

    cy.contains('Feasibility').should('exist');

    cy.contains('Statement Of Position').click();
    cy.contains(`Net Position: ${statementOfPosition.output.initial.netPosition.currency}`).should('exist');
    cy.autocomplete('input.parties', ['John Smith']);

    cy.contains('h6', 'Pre-Fill Data').should('exist');
    cy.contains("John Smith's Assets and Liabilities").should('exist');
    cy.clickButton('Pre-Fill Data');
    cy.contains('h6', 'Pre-Fill Data').should('not.exist');

    cy.getByData('propertyTable')
      .scrollIntoView()
      .within(() => {
        cy.get('tbody>tr').should('have.length', 3);
        cy.getByName('input.property.1.asset.description').should('have.value', 'Owner Occupied');
        cy.getByName('input.property.1.asset.amount').should('have.value', '1,500,000');
        cy.getByName('input.property.1.liability.description').should('have.value', 'Mortgage - Owner Occupied (CBA)');
        cy.getByName('input.property.1.liability.amount').should('have.value', '400,000');
      });
  });
});
