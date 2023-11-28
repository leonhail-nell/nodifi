import { MockClient, withBaseProviders } from '@/utils';
import { MonthlyCommitmentForm } from './MonthlyCommitmentForm.component';

describe('MonthlyCommitmentForm', () => {
  const client = new MockClient();
  const WrappedComponent = withBaseProviders(MonthlyCommitmentForm, client);
  beforeEach(() => cy.mount(<WrappedComponent />));

  it('renders and contains correct fields', () => {
    cy.contains('Primary Applicant Date Of Birth').should('exist');
    cy.contains('Employment Type').should('exist');
    cy.contains('Residential Status').should('exist');
  });
});
