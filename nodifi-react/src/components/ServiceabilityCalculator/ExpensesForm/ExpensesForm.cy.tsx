import { MockClient, withBaseProviders } from '@/utils';
import { ExpensesForm } from './ExpensesForm.component';

describe('ExpensesForm', () => {
  const client = new MockClient();
  const WrappedComponent = withBaseProviders(ExpensesForm, client);
  beforeEach(() => cy.mount(<WrappedComponent />));

  it('renders and contains correct fields', () => {
    cy.contains('Monthly Accommodation Expenses *').should('exist');
    cy.contains('Credit Card Limit').should('exist');
    cy.contains('Mortgage Balance').should('exist');
    cy.contains('Other Liability Monthly Expenses').should('exist');
    cy.contains('Monthly General Living Expenses').should('exist');
  });
});
