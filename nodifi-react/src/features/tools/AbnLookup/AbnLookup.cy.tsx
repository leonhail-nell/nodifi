import { AbnLookup } from '@/features';
import { MockClient, withBaseProviders } from '@/utils';
import { BusinessEntityDataFactory, SearchResultsDataFactory } from '@/utils/factories';

describe('AbnLookup', () => {
  const client = new MockClient()
    .mockEndpoint('get', 'abr/search/name', SearchResultsDataFactory.createMany(20))
    .mockEndpoint('get', 'abr/search/abn', BusinessEntityDataFactory.createMany(1));

  it('it can search random business name', () => {
    const WrappedComponent = withBaseProviders(AbnLookup, client);

    cy.mount(<WrappedComponent />);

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
    cy.contains('Entity Name').should('exist');
    cy.contains('State').should('exist');
    cy.contains('Status').should('exist');
    cy.contains('Business Details').should('exist');
    cy.contains('No ABN Selected.').should('exist');

    // Filtering the data

    cy.get('#AbnSearchTable tbody tr')
      .its('length')
      .should('be.gt', 0)
      .then((length) => {
        cy.contains('Active Filters').click();
        cy.get('#ActiveFilter').contains('Location Filter Method').should('exist');
        cy.get('#ActiveFilter').contains('State').should('exist');
        cy.get('#ActiveFilter').contains('Postcode').should('exist');
        cy.get('#ActiveFilter').contains('All').should('exist');
        cy.get('#ActiveFilter').contains('Status').should('exist');
        cy.get('#ActiveFilter').contains('Active').should('exist');
        cy.get('#ActiveFilter').contains('Clear Filters').should('exist');

        cy.get('#ActiveFilterMethodSelect').contains('Postcode').click();
        cy.get('#ActiveFilterPostcodeField').type('1');
        cy.get('#AbnSearchTable tbody tr').should('have.length.lessThan', length);
        cy.get('#ActiveFilterMethodSelect').contains('State').click();

        cy.get('#ActiveFilterStateSelect').click();
        cy.get('.MuiMenu-paper ul li').first().click();
        cy.get('#AbnSearchTable tbody tr').should('have.length.lessThan', length);
        cy.get('#ActiveFilterStateSelect').click();
        cy.get('.MuiMenu-paper ul li').contains('All').click();
        cy.get('#ActiveFilterStatusSelect').contains('Active').click();
        cy.get('#AbnSearchTable tbody tr').should('have.length.lessThan', length);
        cy.get('#ActiveFilter').contains('Clear Filters').click();
      });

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
