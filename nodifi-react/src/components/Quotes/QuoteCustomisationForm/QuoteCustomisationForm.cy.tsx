import { QuoteCustomisationForm } from '@/components';
import { MockClient, withBaseProviders } from '@/utils';

describe('QuoteCustomisationForm', () => {
  const client = new MockClient();
  const WrappedComponent = withBaseProviders(QuoteCustomisationForm, client);
  beforeEach(() => cy.mount(<WrappedComponent />));

  it('renders and contains correct fields', () => {
    cy.contains('Origination Fee').should('exist');
    cy.contains('Customer Rate Reduction').should('exist');
  });
});
