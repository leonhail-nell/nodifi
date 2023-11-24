import { ApplicantSituationFormCommercial } from '@/components';
import { MockClient, withBaseProviders } from '@/utils';

describe('ApplicantSituationFormCommercial', () => {
  const client = new MockClient();
  const WrappedComponent = withBaseProviders(ApplicantSituationFormCommercial, client);
  beforeEach(() => cy.mount(<WrappedComponent />));

  it('renders and contains correct fields', () => {
    cy.contains('Business Income Verification Method').should('exist');
    cy.contains('ABN Registered Date').should('exist');
    cy.contains('Is The Applicant GST Registered').should('exist');
    cy.contains('Business Type').should('exist');
    cy.contains('Key Person Situation').should('exist');
    cy.contains('Residential Status').should('exist');
    cy.contains('Credit Defaults').should('exist');
    cy.contains('Bankruptcy Claimed In Past').should('exist');
    cy.contains("Do you know the client's credit score?").should('exist');
    cy.contains('Comprehensive Credit Score').should('exist');
  });
});
