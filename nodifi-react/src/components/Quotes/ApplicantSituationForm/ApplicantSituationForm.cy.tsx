import { ApplicantSituationForm } from '@/components';
import { MockClient, withBaseProviders } from '@/utils';

describe('ApplicantSituationForm', () => {
  const client = new MockClient();
  const WrappedComponent = withBaseProviders(ApplicantSituationForm, client);
  beforeEach(() => cy.mount(<WrappedComponent />));

  it('renders and contains correct fields', () => {
    cy.contains('Primary Applicant Date Of Birth').should('exist');
    cy.contains('Employment Type').should('exist');
    cy.contains('Residential Status').should('exist');
    cy.contains('Has Investment Property').should('exist');
    cy.contains('Credit Defaults').should('exist');
    cy.contains('Bankruptcy Claimed In Past').should('exist');
    cy.contains("Do you know the client's credit score").should('exist');
  });

  it('can fill out form', () => {
    cy.contains('Primary Applicant Date Of Birth')
      .click()
      .focused()
      .type('10/10/1980')
      .should('contain.value', '10/10/1980');

    cy.contains('Employment Type').dblclick().type('Full-');
    cy.contains('Full-Time').click();
    cy.get('[id=employmentType]').should('have.value', 'Full-Time');

    cy.contains('Residential Status').dblclick().type('Boarder');
    cy.contains('Boarder').click();
    cy.get('[id=residentialStatus]').should('have.value', 'Boarder');

    cy.get('[name=hasInvestmentProperty]').within(() => {
      cy.contains('No').should('exist');
      cy.contains('Yes').click();
    });

    cy.get('[name=creditDefaults]').within(() => {
      cy.contains('Paid').should('exist');
      cy.contains('Unpaid').should('exist');
      cy.contains('None').click();
    });

    cy.get('[name=bankruptcyClaimed]').within(() => {
      cy.contains('No').should('exist');
      cy.contains('Yes').click();
    });

    cy.get('[name=hasCreditScore]').within(() => {
      cy.contains('No').should('exist');
      cy.contains('Yes').click();
    });

    cy.contains('Comprehensive Credit Score').dblclick().focused().type('1000').should('have.value', '1000');
  });
});
