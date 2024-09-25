import { AbnLookupFeature } from '@/features';
import { BaseProvider } from '@/providers';
import { BusinessEntityDataFactory, SearchResultsDataFactory } from '@/utils/Factories';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

describe('AbnLookupFeature', () => {
  const WrappedComponent = () => (
    <BaseProvider apiUrl={'http://localhost/'} token={''}>
      <MemoryRouter>
        <AbnLookupFeature />
      </MemoryRouter>
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/abr/search/name', () => {
        return HttpResponse.json(SearchResultsDataFactory.createManyPaginated(20, 0, 25, new URL('http://localhost/')));
      }),
      http.get('http://localhost/abr/search/abn', () => {
        return HttpResponse.json(BusinessEntityDataFactory.createMany(1));
      }),
    ]);
  });

  beforeEach(() => {
    cy.mount(<WrappedComponent />);
  });

  it('it can search random business name', () => {
    // Intitial content of the page
    cy.get('#SearchField').should('have.value', '');
    cy.contains('Australian Business Register').should('exist');

    // Fetching data base on search input
    cy.get('#SearchField').type('nodifi');
    cy.get('[data-testid="search-abn-button"]').click();
    cy.get('[data-testid="abn-search-table"]').find('tbody tr').should('have.length.greaterThan', 0);
    cy.contains('Active Filters').should('exist');
    cy.contains('Results').should('exist');
    cy.contains('ABN').should('exist');
    cy.contains('Name').should('exist');
    cy.contains('Type').should('exist');
    cy.contains('Location').should('exist');

    // Setting the selected Abn from the table
    cy.get('[data-testid="abn-search-table"]').find('tbody tr').first().click();
    cy.contains('Business Details').should('exist');
    cy.contains('Current').should('exist');
    cy.get('[data-testid="abn-search-business-details-drawer"]')
      .find('table tbody tr')
      .should('have.length.greaterThan', 0);
    cy.contains('Historical').should('exist');
    cy.contains('Historical').click();
    cy.get('[data-testid="abn-search-business-details-drawer"]')
      .find('table tbody tr')
      .should('have.length.greaterThan', 0);
  });
});
