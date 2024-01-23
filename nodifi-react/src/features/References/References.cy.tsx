import { References } from '@/features';
import { BaseProvider } from '@/providers';
import { ReferencesFactory } from '@/utils/Factories';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

describe('Securities', () => {
  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <References />
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/references/69a93505-8f2b-4bc1-8dd5-0f1539660770', () => {
        return HttpResponse.json(ReferencesFactory.createMany(5));
      }),
    ]);
  });

  beforeEach(() =>
    cy.mount(
      <MemoryRouter initialEntries={['/references/69a93505-8f2b-4bc1-8dd5-0f1539660770']}>
        <WrappedComponent />
      </MemoryRouter>
    )
  );

  it('renders with a list of securities', () => {
    cy.get('[data-testid="references-table"]').should('exist');
    cy.get('[data-testid="references-table"]').find('tbody').find('tr').should('have.length', 5);
  });
});
