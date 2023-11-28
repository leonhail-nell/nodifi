import { MockClient, withBaseProviders } from '@/utils';
import { IncomeForm } from './IncomeForm.component';

describe('IncomeForm', () => {
  const client = new MockClient();
  const WrappedComponent = withBaseProviders(IncomeForm, client);
  beforeEach(() => cy.mount(<WrappedComponent />));

  it('renders and contains correct fields', () => {
    cy.contains('New Payment Estimate').should('exist');
  });
});
