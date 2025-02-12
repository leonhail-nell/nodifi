export const autocomplete = (name: string, options: { label: string; value: string }[] | string[]) => {
  const selector = `[name="${name}"]`;

  cy.get(selector).should('exist');

  for (const option of options) {
    cy.get(selector)
      .click()
      .then(() => {
        cy.get('[role="listbox"]').within(() =>
          cy.contains(typeof option === 'string' ? option : option.label).click()
        );
      });
  }

  return cy.get(selector);
};
