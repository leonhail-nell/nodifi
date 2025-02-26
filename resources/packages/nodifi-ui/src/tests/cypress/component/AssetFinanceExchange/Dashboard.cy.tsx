describe('Asset Finance Exchange - Dashboard', () => {
  beforeEach(() => {
    cy.mountRouterComponentWithContainer({
      containerProps: {
        sx: {
          maxWidth: '100vw !important',
          height: '100vh',
        },
      },
      isAfx: true,
    });
    cy.navigateTo(`/dashboard`);
  });

  it('shows the dashboard with a summary and deals available', () => {
    cy.contains('h2', 'Dashboard').should('exist');

    cy.contains('h2', 'Deal Overview').should('exist');
    cy.contains('h3', 'Deals').should('exist');

    cy.contains('body', 'Submitted').should('exist');
    cy.contains('body', 'Active').should('exist');
    cy.contains('body', 'Settled').should('exist');

    cy.getByData('dashboard-table').within(() => {
      cy.get('tbody').children().should('have.length', 3);

      cy.get('tbody > tr')
        .eq(0)
        .within(() => {
          cy.contains('p', 'John Doe').should('exist');
          cy.contains('p', 'Yes').should('exist');
          cy.contains('p', '$12,345.00').should('exist');
          cy.contains('p', '10/02/2025').should('exist');
          cy.contains('p', 'APPS.071985').should('exist');
          cy.contains('p', 'LMG Asset Finance').should('exist');
          cy.contains('p', 'Co-Pilot').should('exist');
          cy.contains('span', 'Draft').should('exist');
        });

      cy.get('tbody > tr')
        .eq(1)
        .within(() => {
          cy.contains('p', 'Test User').should('exist');
          cy.contains('p', 'No').should('exist');
          cy.contains('p', '$12,345.00').should('exist');
          cy.contains('p', '10/02/2025').should('exist');
          cy.contains('p', 'APPS.071985').should('exist');
          cy.contains('p', 'LMG Asset Finance').should('exist');
          cy.contains('p', 'Referral').should('exist');
          cy.contains('span', 'Review').should('exist');
        });

      cy.get('tbody > tr')
        .eq(2)
        .within(() => {
          cy.contains('p', 'Jane Doe').should('exist');
          cy.contains('p', 'Yes').should('exist');
          cy.contains('p', '$12,345.00').should('exist');
          cy.contains('p', '10/02/2025').should('exist');
          cy.contains('p', 'APPS.071985').should('exist');
          cy.contains('p', 'LMG Asset Finance').should('exist');
          cy.contains('p', 'Referral').should('exist');
          cy.contains('span', 'Closed Won').should('exist');
        });
    });
  });
});
