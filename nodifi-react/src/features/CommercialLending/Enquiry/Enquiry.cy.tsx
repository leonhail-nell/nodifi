import { EnquiryIndex } from '@/pages';
import { BaseProvider } from '@/providers';
import { RoleDataFactory } from '@/utils/Factories';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

describe('Enquiry', () => {
  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <EnquiryIndex />
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/key-contacts', () => {
        return HttpResponse.json(RoleDataFactory.examplePerson().createMany(5));
      }),
    ]);
  });

  beforeEach(() =>
    cy.mount(
      <MemoryRouter initialEntries={['/enquiry/:application']}>
        <WrappedComponent />
      </MemoryRouter>
    )
  );

  it('renders with a list of key contacts', () => {
    cy.get('[data-testid="key-contacts-table"]').should('exist');
    cy.get('[data-testid="key-contacts-table"]').find('tbody').find('tr').should('have.length', 5);
  });
});
