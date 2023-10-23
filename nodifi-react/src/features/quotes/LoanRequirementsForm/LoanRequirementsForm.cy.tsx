import { MockClient, withBaseProviders } from '@/utils';
import { LoanRequirementsForm } from './LoanRequirementsForm.component';

describe('LoanRequirementsForm', () => {
  const client = new MockClient().mockEndpoint('get', 'ping').withResponse({ ping: 'pong' });
  const WrappedComponent = withBaseProviders(LoanRequirementsForm, client);
  beforeEach(() => cy.mount(<WrappedComponent />));

  it('renders and contains correct fields', () => {
    cy.contains('Purchase Price').should('exist');
    cy.contains('Cash Deposit').should('exist');
    cy.contains('Trade In Value').should('exist');
    cy.contains('Payout Amount').should('exist');
    cy.contains('Required Loan Amount').should('exist');
    cy.contains('Preferred Loan Term').should('exist');
    cy.contains(/^Balloon Method$/).should('exist');
    cy.contains(/^Balloon$/).should('exist');
  });

  describe('purchase price field', () => {
    it('displays required error', () => {
      cy.contains('Purchase Price').click();
      cy.focused().type('50').clear();
      cy.contains('Purchase price is required');
    });

    it('does not accept non numeric values', () => {
      cy.contains('Purchase Price').click();
      cy.focused().type('abc!@#').should('be.empty');
    });

    it('accepts digits', () => {
      cy.contains('Purchase Price').click();
      cy.focused().type('123').should('have.value', '123');
    });

    it('formats number correctly', () => {
      cy.contains('Purchase Price').click();
      cy.focused().type('50000').should('have.value', '50,000');
    });
  });

  describe('cash deposit field', () => {
    it('displays required error', () => {
      cy.contains('Cash Deposit').click();
      cy.focused().type('50').clear();
      cy.contains('Cash deposit is required');
    });

    it('does not accept non numeric values', () => {
      cy.contains('Cash Deposit').click();
      cy.focused().type('abc!@#').should('be.empty');
    });

    it('accepts numeric values', () => {
      cy.contains('Cash Deposit').click();
      cy.focused().type('123').should('have.value', '123');
    });

    it('formats number correctly', () => {
      cy.contains('Cash Deposit').click();
      cy.focused().type('50000').should('have.value', '50,000');
    });
  });

  describe('trade in value field', () => {
    it('displays required error', () => {
      cy.contains('Trade In Value').click();
      cy.focused().type('50').clear();
      cy.contains('Trade in value is required');
    });

    it('does not accept non numeric values', () => {
      cy.contains('Trade In Value').click();
      cy.focused().type('abc!@#').should('be.empty');
    });

    it('accepts numeric values', () => {
      cy.contains('Trade In Value').click();
      cy.focused().type('123').should('have.value', '123');
    });

    it('formats number correctly', () => {
      cy.contains('Trade In Value').click();
      cy.focused().type('50000').should('have.value', '50,000');
    });
  });

  describe('payout amount field', () => {
    it('displays required error', () => {
      cy.contains('Payout Amount').click();
      cy.focused().type('50').clear();
      cy.contains('Payout amount is required');
    });

    it('does not accept non numeric values', () => {
      cy.contains('Payout Amount').click();
      cy.focused().type('abc!@#').should('be.empty');
    });

    it('accepts numeric values', () => {
      cy.contains('Payout Amount').click();
      cy.focused().type('123').should('have.value', '123');
    });

    it('formats number correctly', () => {
      cy.contains('Payout Amount').click();
      cy.focused().type('50000').should('have.value', '50,000');
    });
  });

  describe('required loan amount field', () => {
    it('is disabled', () => {
      cy.get('#requiredLoanAmount').should('have.attr', 'disabled');
    });

    it('calculates correctly', () => {
      cy.contains('Purchase Price').click();
      cy.focused().type('50000').should('have.value', '50,000');
      cy.get('#requiredLoanAmount').should('have.value', '50,000');

      cy.contains('Cash Deposit').click();
      cy.focused().type('5000').should('have.value', '5,000');
      cy.get('#requiredLoanAmount').should('have.value', '45,000');

      cy.contains('Trade In Value').click();
      cy.focused().type('5000').should('have.value', '5,000');
      cy.get('#requiredLoanAmount').should('have.value', '40,000');

      cy.contains('Payout Amount').click();
      cy.focused().type('5000').should('have.value', '5,000');
      cy.get('#requiredLoanAmount').should('have.value', '45,000');
    });
  });

  describe('preferred loan term field', () => {
    it('has default value 12', () => {
      cy.contains('Preferred Loan Term').click();
      cy.focused().should('have.value', '12');
    });

    it('can change value', () => {
      cy.contains('Preferred Loan Term').click();
      cy.focused().click();
      cy.contains('24').click();
      cy.focused().should('have.value', '24');
    });
  });

  describe('balloon method field', () => {
    it('has default value $', () => {
      cy.get('button[value="$"]').should('have.attr', 'aria-pressed', 'true');
      cy.get('#balloon').parent().contains('$');
      cy.get('#balloon').type('5000').should('have.value', '5,000');
    });

    it('can change value', () => {
      cy.get('button[value="%"]').click().should('have.attr', 'aria-pressed', 'true');
      cy.get('#balloon').parent().contains('%');
    });
  });

  describe('balloon field', () => {
    describe('when balloon method $', () => {
      it('displays required error', () => {
        cy.get('#balloon').click();
        cy.focused().type('50').clear();
        cy.contains('Balloon is required');
      });

      it('does not accept non numeric values', () => {
        cy.get('#balloon').type('abc!@#').should('have.value', '');
      });

      it('accepts numeric values', () => {
        cy.get('#balloon').type('5000').should('have.value', '5,000');
      });
    });

    describe('when balloon method %', () => {
      it('displays required error', () => {
        cy.get('button[value="%"]').click().should('have.attr', 'aria-pressed', 'true');
        cy.get('#balloon').parent().contains('%');
        cy.get('#balloon').click();
        cy.focused().type('50').clear();
        cy.contains('Balloon is required');
      });

      it('does not accept non numeric values', () => {
        cy.get('button[value="%"]').click().should('have.attr', 'aria-pressed', 'true');
        cy.get('#balloon').parent().contains('%');
        cy.get('#balloon').type('abc!@#').should('have.value', '');
      });

      it('accepts numeric values', () => {
        cy.get('button[value="%"]').click().should('have.attr', 'aria-pressed', 'true');
        cy.get('#balloon').parent().contains('%');
        cy.get('#balloon').type('150').should('have.value', '100');
        cy.get('#balloon').clear().type('50').should('have.value', '50');
        cy.get('#balloon').clear().type('-50').should('have.value', '50');
      });
    });
  });
});
