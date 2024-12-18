import './commands';

export const radioByName = (name: string, options: string[]) => {
  cy.getByName(name).as(`radio-${name}`);

  cy.get(`@radio-${name}`)
    .should('exist')
    .within(() => {
      for (const option of options) {
        cy.clickButton(option);

        cy.contains('button', option).should('have.attr', 'aria-pressed', 'true');

        for (const otherOption of options.filter((o) => o !== option)) {
          cy.contains('button', otherOption).should('have.attr', 'aria-pressed', 'false');
        }
      }
    });

  return cy.get(`@radio-${name}`);
};

export const checkboxByName = (name: string, options: string[]) => {
  cy.getByName(name).should('exist');

  for (const option of options) {
    cy.get(`[value="${option}"]`).click();
  }
};
