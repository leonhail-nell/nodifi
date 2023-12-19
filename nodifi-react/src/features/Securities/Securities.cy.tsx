import { Securities } from '@/features';
import { BaseProvider } from '@/providers';
import { SecuritiesFactory } from '@/utils/Factories';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

describe('Securities', () => {
  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <Securities applicationGuid="69a93505-8f2b-4bc1-8dd5-0f1539660770" />{' '}
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/securities/69a93505-8f2b-4bc1-8dd5-0f1539660770', () => {
        return HttpResponse.json(SecuritiesFactory.createMany(5));
      }),
    ]);
  });

  beforeEach(() =>
    cy.mount(
      <MemoryRouter initialEntries={['/securities']}>
        <WrappedComponent />
      </MemoryRouter>
    )
  );

  it('renders with a list of securities', () => {
    cy.get('#securities-table').should('exist');
    cy.get('#securities-table').find('tbody').find('tr').should('have.length', 10);
  });
});
