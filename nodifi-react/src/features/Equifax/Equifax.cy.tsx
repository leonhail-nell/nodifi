import { equifaxReports } from '@/components';
import { Equifax } from '@/features';
import { BaseProvider } from '@/providers';
import { GroupDataFactory } from '@/utils/Factories';
import { Container } from '@mui/material';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';
import { equifaxUserData, equifaxUserDataNotEnabled } from './Equifax.fixtures';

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
        return HttpResponse.json(equifaxUserDataNotEnabled);
      }),
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(equifaxUserData);
      }),
      http.get('http://localhost/equifax-reports', () => {
        return HttpResponse.json(equifaxReports);
      }),
      http.get('http://localhost/equifax/group/**/check', () => {
        return HttpResponse.json(GroupDataFactory.create({ canUseEquifax: false }));
      }),
      http.patch('http://localhost/equifax/group/**/enable', () => {
        return HttpResponse.json(GroupDataFactory.create({ canUseEquifax: true }));
      }),
      http.patch('http://localhost/equifax/group/**/disable', () => {
        return HttpResponse.json(GroupDataFactory.create({ canUseEquifax: false }));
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

  it('renders the report tabs screen', () => {
    cy.contains('Welcome to Equifax Tools!').should('exist');
  });

  it('shows the enable equifax drawer and can enable equifax', () => {
    cy.contains('Enable Equifax').click();
    cy.contains('Enable Equifax integration').click();
    cy.get('.MuiDrawer-modal').find('button').eq(2).click();
    cy.contains('Available Reports').should('exist');
    cy.contains('Report History').should('exist');
  });
});
