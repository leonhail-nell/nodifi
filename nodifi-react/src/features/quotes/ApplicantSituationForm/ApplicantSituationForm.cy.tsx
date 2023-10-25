import { MockClient, withBaseProviders } from '@/utils';
import { ApplicantSituationForm } from './ApplicantSituationForm.component';

describe('ApplicantSituationForm', () => {
  const client = new MockClient();
  const WrappedComponent = withBaseProviders(ApplicantSituationForm, client);
  beforeEach(() => cy.mount(<WrappedComponent />));

  it('renders and contains correct fields', () => {
    cy.contains('Primary Applicant Date Of Birth').should('exist');
    cy.contains('Employment Type').should('exist');
    cy.contains('Residential Status').should('exist');
  });
});
