import { accommodation, application, expenses } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Expenses', () => {
  it('renders accommodation expenses table', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/expenses`);
    cy.contains('Accommodation Expenses').should('exist');
    cy.contains('No accommodation expenses found, please add the current occupancy for the person first.').should(
      'exist'
    );
  });

  it('renders accommodation expenses with records', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/expenses/accommodation`, () => {
        return HttpResponse.json(accommodation.get);
      }),
    ]);
    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/expenses`);
    cy.contains('John Dee').should('exist');
    cy.contains('John Dee').click();
    cy.contains('Edit Accommodation Expenses').should('exist');
    cy.autocomplete('kind', ['Living With Parents']);
    cy.getByName('kind').should('have.value', 'Living With Parents');
    cy.getByName('paymentAmount').clear().type('3000');
    cy.getByName('paymentAmount').should('have.value', '3,000');

    cy.autocomplete('paymentFrequency', ['Monthly']);
    cy.getByName('paymentFrequency').should('have.value', 'Monthly');
    cy.contains('Cancel').click();
    cy.contains('Edit Accommodation Expenses').should('not.exist');
  });

  it('can fill out the expenses form', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/expenses/living`, () => {
        return HttpResponse.json(expenses.initial);
      }),
    ]);

    cy.navigateTo(`/v2/applications/${application.get.guid}/individual/expenses`);

    cy.contains('h2', 'Expenses').should('exist');
    cy.contains('Monthly Household Living Expenses').should('exist');

    cy.getByName('otherGeneralLiving.groceriesFoodAndAlcohol').clear();
    cy.getByName('otherGeneralLiving.groceriesFoodAndAlcohol').type('100');

    cy.getByName('vehicleRunningCosts.motorVehicleMaintenance').clear().type('100');
    cy.getByName('utilitiesAndCommunications.electricity').clear().type('100');
    cy.getByName('otherGeneralLiving.recreationAndEntertainment').clear().type('100');
    cy.getByName('utilitiesAndCommunications.phoneAndInternet').clear().type('100');
    cy.getByName('education.earlyChildhoodEducation').clear().type('100');
    cy.getByName('otherGeneralLiving.familyMaintenance').clear().type('100');
    cy.getByName('insurances.homeAndContentsInsurance').clear().type('100');
    cy.getByName('education.publicSchooling').clear().type('100');
    cy.getByName('otherGeneralLiving.otherGeneralLiving').clear().type('100');
  });
});
