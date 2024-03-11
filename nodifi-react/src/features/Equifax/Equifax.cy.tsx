import { Equifax } from '@/features';
import { BaseProvider } from '@/providers';
import { Container } from '@mui/material';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';
import { connectorsData, userData } from './Equifax.fixtures';

describe('Equifax', () => {
  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <MemoryRouter initialEntries={['/equifax']}>
        <Equifax />
      </MemoryRouter>
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(userData);
      }),
      http.get(`http://localhost/connectors?users[]=3`, () => {
        return HttpResponse.json(connectorsData);
      }),
    ]);
  });

  beforeEach(() => {
    cy.mount(
      <Container sx={{ display: 'flex', height: '100vh' }}>
        <WrappedComponent />
      </Container>
    );
  });

  it('renders the welcome screen', () => {
    cy.contains('Welcome to Equifax Tools!').should('exist');
  });
});
