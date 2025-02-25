export const clickByName = (name: string) => {
  return cy.getByName(name).scrollIntoView().should('be.visible').should('not.be.disabled').click();
};

export const clickByData = (name: string) => {
  return cy.getByData(name).scrollIntoView().should('be.visible').should('not.be.disabled').click();
};


export const clickById = (name: string) => {
  return cy.getById(name).scrollIntoView().should('be.visible').should('not.be.disabled').click();
};

export const clickButton = (name: string) => {
  return cy
    .contains('button', name)
    .scrollIntoView()
    .should('be.visible')
    .should('not.be.disabled')
    .click({ force: true });
};
