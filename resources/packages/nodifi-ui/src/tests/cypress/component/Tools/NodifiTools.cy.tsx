import { nodifiToolsRoutes } from '@/routes';

describe('MyCRM Tools', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: nodifiToolsRoutes,
      initialRoute: '/tools',
    });
  });

  it('renders all nodifi tools navigation cards', () => {
    cy.getByData('glassGuide').should('exist');
    cy.getByData('abnLookup').should('exist');
    cy.getByData('servicingCalculator').should('exist');
    cy.getByData('equifaxReports').should('exist');
    cy.getByData('payCalculator').should('exist');
    cy.getByData('propertyDevelopment').should('exist');
    cy.getByData('weightedLease').should('exist');
    cy.getByData('statementPosition').should('exist');
    cy.getByData('basProfit').should('exist');
  });
});
