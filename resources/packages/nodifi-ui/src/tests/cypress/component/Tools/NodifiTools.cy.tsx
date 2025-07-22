describe('MyCRM Tools', () => {
  it('renders all nodifi tools navigation cards', () => {
    cy.navigateTo('/tools');

    cy.contains('Tools').should('exist');
    cy.contains("Glass's Guide").should('exist');
    cy.contains('ABN Lookup').should('exist');
    cy.contains('Servicing Calculator').should('exist');
    cy.contains('Equifax Reports').should('exist');
    cy.contains('Year to Date Pay Calculator').should('exist');
    cy.contains('Property Development Funding Worksheet').should('exist');
    cy.contains('Weighted Average Lease Calculator').should('exist');
    cy.contains('Statement of Position').should('exist');
    cy.contains('BAS Profit Calculator').should('exist');
  });
});
