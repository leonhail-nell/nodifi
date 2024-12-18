import { nodifiToolsRoutes } from '@/routes';

describe('AbnLookupFeature', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: nodifiToolsRoutes,
      initialRoute: '/abr/search/abn',
    });
  });

  it('it can search for an ABN by business name', () => {
    cy.getByData('searchField').should('have.value', '');
    cy.contains(
      'h5',
      'This tool is also available when completing the roles for a commercial application allowing you to quickly pre-fill the details from the database directly into the application.'
    ).should('exist');

    cy.getByData('searchField').type('nodifi');
    cy.getByData('search-abn-button').click();
    cy.getByData('abn-search-table').find('tbody tr').should('have.length.greaterThan', 0);
    cy.contains('Active Filters').should('exist');
    cy.contains('Results').should('exist');
    cy.contains('ABN').should('exist');
    cy.contains('Name').should('exist');
    cy.contains('Type').should('exist');
    cy.contains('Location').should('exist');

    cy.getByData('abn-search-table').find('tbody tr').first().click();
    cy.contains('Business Details').should('exist');
    cy.contains('Current').should('exist');
    cy.getByData('abn-search-business-details-drawer').find('table tbody tr').should('have.length.greaterThan', 0);
    cy.contains('Historical').should('exist');
    cy.contains('Historical').click();
    cy.getByData('abn-search-business-details-drawer').find('table tbody tr').should('have.length.greaterThan', 0);
  });
});
