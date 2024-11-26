import { BaseProvider } from '@/providers';
import { applicationRoutes } from '@/routes';
import { NodifiEnumValuesApplicationType } from '@/types/enums';
import { ApplicationDataFactory, ReferencesFactory } from '@/utils/Factories';
import { HttpResponse, http } from 'msw';
import { RouterProvider, createMemoryRouter } from 'react-router-dom';

describe('References', () => {
  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/applications/69a93505-8f2b-4bc1-8dd5-0f1539660770', () => {
        return HttpResponse.json(
          ApplicationDataFactory.create({
            applicationType: NodifiEnumValuesApplicationType.ConsumerIndividual,
            applicantType: 'people',
            isCommercial: false,
          })
        );
      }),
      http.get('http://localhost/applications/69a93505-8f2b-4bc1-8dd5-0f1539660770/forms/references', () => {
        return HttpResponse.json(ReferencesFactory.createMany(5));
      }),
    ]);
  });

  beforeEach(() => {
    const router = createMemoryRouter(applicationRoutes(), {
      initialEntries: ['/v2/applications/69a93505-8f2b-4bc1-8dd5-0f1539660770/individual/references'],
    });

    cy.mount(
      <BaseProvider apiUrl={'http://localhost/'} token={''}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  });

  it('renders with a list of references', () => {
    cy.get('[data-testid="references-table"]').should('exist');
    cy.get('[data-testid="references-table"]').find('tbody').find('tr').should('have.length', 5);
  });
});
