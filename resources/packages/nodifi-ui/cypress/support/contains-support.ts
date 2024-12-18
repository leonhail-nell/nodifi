import './commands';

export const containsExact = (name: string) => {
  return cy.contains(new RegExp(`^${name.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')}$`), { matchCase: true });
};
