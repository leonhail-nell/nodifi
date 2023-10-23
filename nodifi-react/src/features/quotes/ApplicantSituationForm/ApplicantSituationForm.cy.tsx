import { MockClient, withBaseProviders } from '@/utils';
import { ApplicantSituationForm } from './ApplicantSituationForm.component';

describe('ApplicantSituationForm', () => {
  const client = new MockClient().mockEndpoint('get', 'ping').withResponse({ ping: 'pong' });
  const WrappedComponent = withBaseProviders(ApplicantSituationForm, client);
  beforeEach(() => cy.mount(<WrappedComponent />));

  it('renders and contains correct fields', () => {
    cy.contains('Primary Applicant Date Of Birth').should('exist');
    cy.contains('Employment Type').should('exist');
    cy.contains('Residential Status').should('exist');
  });
});
