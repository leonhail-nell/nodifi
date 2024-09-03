import { ServiceabilityCalculator } from '@/features';
import { BaseProvider } from '@/providers';
import { LenderResultsDataFactory } from '@/utils/Factories';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

describe('ServiceabilityCalculatorFormWrapper', () => {
  const WrappedComponent = () => (
    <BaseProvider apiUrl={'http://localhost/'} token={''}>
      <MemoryRouter>
        <ServiceabilityCalculator />
      </MemoryRouter>
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.post('http://localhost/servicing-calculator', () => {
        return HttpResponse.json(LenderResultsDataFactory.createMany(20));
      }),
    ]);
  });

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
    cy.contains('Net Monthly (Primary Applicant)').should('exist');
    cy.contains('New Payment Estimate').should('exist');

    cy.contains('Net Monthly (Secondary Applicant)').should('not.exist');
    cy.contains('Mortgage Balance').should('not.exist');
  });
  it('toggles secondary applicant field', () => {
    cy.viewport(1280, 768);
    cy.get('#multipleApplicant').click();
    cy.contains('Net Monthly (Secondary Applicant)').should('exist');
    cy.get('#singleApplicant').click();
    cy.contains('Net Monthly (Secondary Applicant)').should('not.exist');
  });
  it('toggles mortgage field', () => {
    cy.viewport(1280, 768);
    cy.get('#residentialStatusField').click().type('{downArrow}{downArrow}{enter}');
    cy.contains('Mortgage Balance').should('exist');
    cy.get('#residentialStatusField').click().type('{upArrow}{upArrow}{enter}');
    cy.contains('Mortgage Balance').should('not.exist');
  });
});
