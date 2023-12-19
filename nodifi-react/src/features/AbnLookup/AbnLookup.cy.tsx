import { AbnLookup } from '@/features';
import { BaseProvider } from '@/providers';
import { BusinessEntityDataFactory, SearchResultsDataFactory } from '@/utils/Factories';
import { HttpResponse, http } from 'msw';

describe('AbnLookup', () => {
  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <AbnLookup />
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/abr/search/name', () => {
        return HttpResponse.json(SearchResultsDataFactory.createMany(20));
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
    cy.wait(2);
    cy.get('#AbnSearchTable tbody tr').should('have.length.greaterThan', 0);
    cy.contains('Results').should('exist');
    cy.contains('Active Filters').should('exist');
    cy.contains('Results').should('exist');
    cy.contains('ABN').should('exist');
    cy.contains('State').should('exist');
    cy.contains('Status').should('exist');

    cy.get('body').click();

    // Setting the selected Abn from the table
    cy.get('#AbnSearchTable').find('tbody tr').first().click();
    cy.contains('Current').should('exist');
    cy.get('#AbnSearchTab ul li').should('have.length.greaterThan', 0);
    cy.contains('Historical').should('exist');
    cy.contains('Historical').click();
    cy.get('#AbnSearchTab ul li').should('have.length.greaterThan', 0);
    cy.contains('Current').click();
  });
});
