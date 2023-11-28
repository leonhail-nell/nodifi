import { MockClient, withBaseProviders } from '@/utils';
import { LenderResultsDataFactory } from '@/utils/factories';
import { ServiceabilityCalculatorFormWrapper } from './ServiceabilityCalculator.component';

describe('ServiceabilityCalculatorFormWrapper', () => {
  const client = new MockClient().mockEndpoint('post', 'servicing-calculator', LenderResultsDataFactory.createMany(20));
  const WrappedComponent = withBaseProviders(ServiceabilityCalculatorFormWrapper, client);
  beforeEach(() => cy.mount(<WrappedComponent />));

  it('renders and contains correct fields', () => {
    cy.viewport(1280, 768);
    cy.contains('Number of Applicants').should('exist');
    cy.contains('Relationship Status').should('exist');
    cy.contains('Number of Dependants').should('exist');
    cy.contains('Residential Status').should('exist');
    cy.contains('Monthly Accommodation').should('exist');
    cy.contains('Credit Card Limit').should('exist');
    cy.contains('Other Monthly Liabilities').should('exist');
    cy.contains('Monthly General Living').should('exist');
    cy.contains('Net Monthly (primary applicant)').should('exist');
    cy.contains('New Payment Estimate').should('exist');

    cy.contains('Net Monthly (secondary applicant)').should('not.exist');
    cy.contains('Mortgage Balance').should('not.exist');
  });
  it('toggles secondary applicant field', () => {
    cy.viewport(1280, 768);
    cy.get('#multipleApplicant').click();
    cy.contains('Net Monthly (secondary applicant)').should('exist');
    cy.get('#singleApplicant').click();
    cy.contains('Net Monthly (secondary applicant)').should('not.exist');
  });
  it('toggles mortgage field', () => {
    cy.viewport(1280, 768);
    cy.get('#residentialStatusField').click().type('{downArrow}{downArrow}{enter}');
    cy.contains('Mortgage Balance').should('exist');
    cy.get('#residentialStatusField').click().type('{upArrow}{upArrow}{enter}');
    cy.contains('Mortgage Balance').should('not.exist');
  });
  it('show pass only', () => {
    cy.viewport(1280, 768);
    cy.contains('Warning').should('exist');
    cy.get('#showPassOnly').click();
    cy.contains('Warning').should('not.exist');
  });
});
