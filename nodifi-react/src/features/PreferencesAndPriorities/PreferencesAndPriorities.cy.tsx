import { PreferencesAndPriorities } from '@/features';
import { BaseProvider } from '@/providers';
import { ApplicationDataFactory } from '@/utils/Factories';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

describe('Preferences and Priorities', () => {
  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <PreferencesAndPriorities />
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json(ApplicationDataFactory.create());
      }),
    ]);
  });

  beforeEach(() =>
    cy.mount(
      <MemoryRouter initialEntries={['/preferences-and-priorities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0']}>
        <WrappedComponent />
      </MemoryRouter>
    )
  );

  it('renders the preferences and priorities stepper wizard', () => {
    cy.contains('Preferences and Priorities').should('exist');
    cy.contains('Initial Preferences').should('exist');
    cy.contains('Step 1 of 2').should('exist');

    cy.get('[data-testid="primaryAction"]').click();

    cy.contains('Customer Priorities').should('exist');
    cy.contains('Step 2 of 2').should('exist');
  });
});
