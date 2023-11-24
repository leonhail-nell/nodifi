import { TemplateDetailsForm } from '@/components';
import { MockClient, withBaseProviders } from '@/utils';

describe('QuoteCustomisationForm', () => {
  const client = new MockClient();
  const WrappedComponent = withBaseProviders(TemplateDetailsForm, client);
  beforeEach(() => cy.mount(<WrappedComponent />));

  it('renders and contains correct fields', () => {
    cy.contains('Loan Purpose').should('exist');
    cy.contains('Template Name').should('exist');
    cy.contains('Template Description').should('exist');
  });
});
