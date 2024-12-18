import { simpleKYCRoutes } from '@/routes';

describe('SimpleKYC', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: simpleKYCRoutes,
      initialRoute: '/simplekyc',
    });
  });

  it('Renders results table page', () => {
    cy.contains('Boachin Pty Ltd').should('exist');
    cy.get('[placeholder="Search"]').type('Boachin');
    cy.contains('AMERICAN EXPRESS INTERNATIONAL INC').should('not.exist');
    cy.getByData('MoreVertIcon').filter(':visible').click();
    cy.contains('Generate Application').filter(':visible').click();
    cy.contains('Select Application Group').should('exist');
  });

  it('Renders tree view page', () => {
    cy.contains('Boachin Pty Ltd').should('exist');
    cy.get('[placeholder="Search"]').type('Boachin');
    cy.contains('AMERICAN EXPRESS INTERNATIONAL INC').should('not.exist');
    cy.getByData('MoreVertIcon').filter(':visible').click();
    cy.contains('View').filter(':visible').click();
    cy.contains('Running Simple KYC Report').should('exist');
    cy.contains('Simple KYC Report').should('exist');
  });

  it('Renders new report page and can search businesses', () => {
    cy.contains('Report').click();
    cy.contains('New Simple KYC Report').should('exist');
    cy.contains('No Results Found').should('exist');
    cy.get('[placeholder="Search"]').type('AUSTRALIA');
    cy.contains('TESTAR AUSTRALIA PTY LTD').should('exist');
    cy.contains('TESTAR AUSTRALIA PTY LTD').click();
    cy.contains('Review and Generate').should('exist');
    cy.contains('Run and Review').click();
    cy.contains('Run Report').click();
  });
});
