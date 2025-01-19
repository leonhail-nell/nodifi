import 'cypress-real-events';

export type DragType = {
  from: string;
  to: string;
  x?: number;
  y?: number;
  isDataAttribute?: boolean;
};

export const drag = ({ from, to, x = 0, y = 0, isDataAttribute = true }: DragType) => {
  const fromSelector = isDataAttribute ? `[data-testid="${from}"]` : from;
  const toSelector = isDataAttribute ? `[data-testid="${to}"]` : to;

  cy.get(fromSelector).should('exist');
  cy.get(toSelector).should('exist');

  cy.get(fromSelector).realMouseDown({ button: 'left', position: 'top' });
  cy.get(fromSelector).realMouseMove(x, y, { position: 'top' });
  cy.letItCook();

  cy.get(toSelector).realMouseMove(x, y, { position: 'top' });
  cy.get(toSelector).realMouseUp({ button: 'left', position: 'top' });
  cy.letItCook();

  return cy.get(toSelector);
};
