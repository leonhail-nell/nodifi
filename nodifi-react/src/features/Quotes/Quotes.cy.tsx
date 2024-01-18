import { GeneratePdf, GetQuote, ListQuotes, Quotes, RunQuote } from '@/features';
import { BaseProvider } from '@/providers';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

describe('Quotes', () => {
  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <Quotes />
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/quotes', () => {
        return HttpResponse.json(ListQuotes);
      }),
      http.get('http://localhost/quotes/85', () => {
        return HttpResponse.json(GetQuote);
      }),
      http.post('http://localhost/quotes/85/generate-pdf', () => {
        return HttpResponse.json(GeneratePdf);
      }),
      http.post('http://localhost/quotes/run', () => {
        return HttpResponse.json(RunQuote);
      }),
    ]);
  });

  beforeEach(() =>
    cy.mount(
      <MemoryRouter initialEntries={['/quotes']}>
        <WrappedComponent />
      </MemoryRouter>
    )
  );

  it('renders with a list of quotes', () => {
    cy.get('[data-testid="quotes-table"]').should('exist');
    cy.contains('Quote Estimates').should('exist');
    cy.contains('Quote').should('exist');
    cy.get('[data-testid="quotes-table"]').find('tbody').find('tr').should('have.length.greaterThan', 0);
  });

  it('redirects to create quotes page', () => {
    cy.get('[data-testid="page-quote-button"]').should('exist');
    cy.get('[data-testid="page-quote-button"]').click();
    cy.contains('Quote Wizard').should('exist');
    cy.contains('Add New Template').should('exist');
    cy.get('[data-testid="page-back-button"]').should('exist');
    cy.get('[data-testid="page-back-button"]').click();
  });

  it('redirects to edit quote page', () => {
    cy.get('[data-testid="quotes-table"]').find('tbody').find('tr').first().click();
    cy.contains('Quote Estimate').should('exist');
    cy.contains('Quote Customisation').should('exist');
    cy.contains('Quote Estimate').should('exist');
    cy.contains('Results').should('exist');
    cy.contains('Asset Details').should('exist');
    cy.contains('Loan Requirement Details').should('exist');
    cy.contains('Applicant Situation').should('exist');
  });
});
