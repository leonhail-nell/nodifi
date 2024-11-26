import { BaseProvider } from '@/providers';
import { applicationRoutes } from '@/routes';
import { NodifiEnumApplicantType, NodifiEnumValuesApplicationType } from '@/types/enums';
import { ApplicationDataFactory } from '@/utils/Factories';
import { HttpResponse, http } from 'msw';
import { RouterProvider, createMemoryRouter } from 'react-router-dom';

describe('Preferences and Priorities', () => {
  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json(
          ApplicationDataFactory.create({
            applicationType: NodifiEnumValuesApplicationType.ConsumerIndividual,
            applicantType: NodifiEnumApplicantType.Person,
            isCommercial: false,
          })
        );
      }),
    ]);
  });

  beforeEach(() => {
    const router = createMemoryRouter(applicationRoutes(), {
      initialEntries: ['/v2/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/individual/preferences-and-priorities'],
    });

    cy.mount(
      <BaseProvider apiUrl={'http://localhost/'} token={''}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  });

  it('renders the preferences and priorities stepper wizard', () => {
    cy.contains('Preferences and Priorities').should('exist');
    cy.contains('Initial Preferences').should('exist');
    cy.contains('Step 1 of 2').should('exist');
  });
});
