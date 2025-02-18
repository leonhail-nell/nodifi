export const textBoxField = (name: string) => {
  return cy.getByName(name).should('exist').find('[role="textbox"]');
};
