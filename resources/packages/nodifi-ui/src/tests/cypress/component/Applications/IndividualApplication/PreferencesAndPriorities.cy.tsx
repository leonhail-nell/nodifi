import { application, preferencesAndPriorities } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';
import { CustomerPriorityOptions, frequencyOptions, settlementOptions, termOptions } from '../../../../../constants';

describe('Preferences and Priorities Step', () => {
  beforeEach(() => cy.navigateTo(`/v2/applications/${application.get.guid}/individual/preferences-and-priorities`));

  it('can fill in the preferences form', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/preferences-and-priorities`, () => {
        return HttpResponse.json(preferencesAndPriorities.initial);
      }),
    ]);

    cy.getByData('page-loader').should('not.exist');

    cy.contains('Preferences and Priorities').should('exist');

    cy.getByName('initialPreferences.preferredLoanAmount').should('have.attr', 'placeholder', '');
    cy.getByName('initialPreferences.preferredLoanAmount').clear().type('50,000.00');
    cy.getByName('initialPreferences.preferredLoanAmount').should('have.value', '50,000.00');

    cy.getByName('initialPreferences.preferredLoanAmount').clear().type('100,000.00');
    cy.getByName('initialPreferences.preferredLoanAmount').should('have.value', '100,000.00');

    cy.getByName('initialPreferences.preferredBalloon').clear().type('10,000.00');
    cy.getByName('initialPreferences.preferredBalloon').should('have.value', '10,000.00');

    cy.getByName('initialPreferences.preferredBalloon').clear().type('40,000.00');
    cy.getByName('initialPreferences.preferredBalloon').should('have.value', '40,000.00');

    cy.autocomplete('initialPreferences.preferredTerm', termOptions);

    cy.getByName('initialPreferences.preferredTerm').should('have.value', termOptions.at(-1)?.label);

    cy.autocomplete('initialPreferences.preferredSettlement', settlementOptions);

    cy.getByName('initialPreferences.preferredSettlement').should('have.value', settlementOptions.at(-1)?.label);

    cy.getByName('initialPreferences.preferredPayment').should('have.attr', 'placeholder', '');
    cy.getByName('initialPreferences.preferredPayment').clear().type('750.00');
    cy.getByName('initialPreferences.preferredPayment').should('have.value', '750.00');

    cy.autocomplete('initialPreferences.preferredFrequency', frequencyOptions);

    cy.getByName('initialPreferences.preferredFrequency').should('have.value', frequencyOptions.at(-1)?.label);

    cy.radioByName('initialPreferences.additionalPayments', ['No', 'Yes']);

    cy.getByName('initialPreferences.preferredLender').clear().type('Plenti');
    cy.getByName('initialPreferences.preferredLender').should('have.value', 'Plenti');

    cy.getByName('initialPreferences.lenderReason').clear().type('I like Plenti');
    cy.getByName('initialPreferences.lenderReason').should('have.value', 'I like Plenti');
  });

  it('can fill in the priorities form', () => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}/forms/preferences-and-priorities`, () => {
        return HttpResponse.json(preferencesAndPriorities.initial);
      }),
    ]);

    cy.contains('Preferences and Priorities').should('exist');

    cy.clickByData('primaryAction');

    cy.getByData('root').within(() => {
      for (const priority of CustomerPriorityOptions) {
        cy.clickByData(`root-${priority.id}`);
      }
    });

    cy.getByData('container').within(() => {
      for (const priority of CustomerPriorityOptions) {
        cy.getByData(`container-${priority.id}`).should('exist');
      }
    });

    cy.getByData('container').within(() => {
      for (const priority of CustomerPriorityOptions) {
        cy.clickByData(`container-${priority.id}`);
      }
    });

    cy.getByData('root').within(() => {
      for (const priority of CustomerPriorityOptions) {
        cy.getByData(`root-${priority.id}`).should('exist');
      }
    });

    cy.getByData('root').within(() => {
      for (const priority of CustomerPriorityOptions) {
        cy.clickByData(`root-${priority.id}`);
      }
    });

    cy.getByData('container').within(() => {
      for (const priority of CustomerPriorityOptions) {
        cy.getByData(`container-${priority.id}`).should('exist');
      }
    });

    cy.getByName('customerPriorities.otherCustomerPriorities').clear().type('I like Plenti');
  });
});
