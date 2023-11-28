import { MockClient, withBaseProviders } from '@/utils';
import { ApplicationInformationForm } from './ApplicationInformationForm.component';

describe('ApplicationInformationForm', () => {
  const client = new MockClient();
  const WrappedComponent = withBaseProviders(ApplicationInformationForm, client);
  beforeEach(() => cy.mount(<WrappedComponent />));

  it('renders and contains correct fields', () => {
    cy.contains('Relationship Status').should('exist');
    cy.contains('Number of Applicants').should('exist');
    cy.contains('Number of Dependants').should('exist');
    cy.contains('Residential Status').should('exist');
  });
});
