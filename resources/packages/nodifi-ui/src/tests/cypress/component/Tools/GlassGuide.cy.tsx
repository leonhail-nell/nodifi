describe('Glass Guide', () => {
  beforeEach(() => cy.navigateTo('/glass-guide'));

  it('renders glass guide component with correct fields', () => {
    cy.contains('Year').should('exist');
    cy.contains('Manufacturer').should('exist');
    cy.contains('Model').should('exist');
    cy.contains('Variant').should('exist');
    cy.contains('Select Vehicle').should('exist');
  });

  it('can select vehicle', () => {
    cy.get('#year').click();
    cy.contains('2022').click();
    cy.get('#year').should('have.value', '2022');
    cy.get('#manufacturer').click();
  });

  it('can change year and clears other dropdowns', () => {
    cy.get('#year').click();
    cy.contains('2022').click();
    cy.get('#year').should('have.value', '2022');
    cy.get('#manufacturer').click();

    cy.get('#year').click();
    cy.contains('2021').click();
    cy.get('#year').should('have.value', '2021');
    cy.get('#manufacturer').should('have.value', '');
  });
});
