import './commands';

export const getByName = (name: string) => {
  const selector = `[name="${name}"]`;

  return cy.get(selector);
};

export const getByData = (name: string) => {
  const selector = `[data-testid="${name}"]`;

  return cy.get(selector);
};
