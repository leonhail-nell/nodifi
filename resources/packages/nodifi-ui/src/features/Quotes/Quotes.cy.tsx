import { GeneratePdf, GetQuote, ListQuotesPage1, ListQuotesPage2, ListTemplates, RunQuote } from '@/features';
import { useRouter } from '@/hooks';
import { BaseProvider } from '@/providers';
import { quotesRoutes } from '@/routes';
import { Paginator } from '@/types';
import { HttpResponse, http } from 'msw';
import { RouterProvider } from 'react-router-dom';

describe('Quotes', () => {
  const WrappedComponent = () => {
    const router = useRouter(quotesRoutes(), ['/quotes'], true);

    return (
      <BaseProvider apiUrl={'http://localhost/'} token={''}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  };

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/quotes', ({ request }) => {
        const url = new URL(request.url);

        if (url.searchParams.get('template') === '1') {
          return HttpResponse.json<Paginator<App.Data.Quotes.QuoteSettingData>>(ListTemplates);
        }

        if (url.searchParams.get('page') === '1') {
          return HttpResponse.json<Paginator<App.Data.Quotes.QuoteSettingData>>(ListQuotesPage1);
        }

        return HttpResponse.json<Paginator<App.Data.Quotes.QuoteSettingData>>(ListQuotesPage2);
      }),
      http.get('http://localhost/quotes/:id', () => {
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

  beforeEach(() => {
    cy.mount(<WrappedComponent />);
  });

  it('renders with a list of quotes', () => {
    cy.get('[data-testid="quotes-table"]').should('exist');
    cy.contains('Quote Estimates').should('exist');
    cy.contains('Quote').should('exist');
    cy.get('[data-testid="quotes-table"]').find('tbody').find('tr').should('have.length', 10);
    cy.contains('Named Quote').should('exist');
    cy.scrollTo('bottom');
    cy.get('[data-testid="quotes-table"]').find('tbody').find('tr').should('have.length', 13);
    cy.contains('The Last Quote on Page Two').should('exist');
  });

  it('redirects to create quotes page', () => {
    cy.get('[data-testid="page-quote-button"]').should('exist');
    cy.get('[data-testid="page-quote-button"]').click();
    cy.contains('Quote Wizard').should('exist');
    cy.contains('Add New Template').should('exist');
  });

  it('redirects to edit quote page', () => {
    cy.get('[data-testid="quotes-table"]').find('tbody').find('tr').first().scrollIntoView().click();
    cy.contains('Quote Estimate').should('exist');
    cy.contains('Quote Customisation').should('exist');
    cy.contains('Quote Estimate').should('exist');
    cy.contains('Results').should('exist');
    cy.contains('Asset Details').should('exist');
    cy.contains('Loan Requirement Details').should('exist');
    cy.contains('Applicant Situation').should('exist');
  });
});
