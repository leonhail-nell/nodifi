import {
  ConnectorTypesData,
  UserConnectorTypesData,
} from '@/components/IntegrationSettings/IntegrationSettings.fixtures';
import { useRouter } from '@/hooks';
import { BaseProvider } from '@/providers';
import { accountSettingsRoutes } from '@/routes';
import { Container } from '@mui/material';
import { HttpResponse, http } from 'msw';
import { RouterProvider } from 'react-router-dom';

describe('User Settings', () => {
  const WrappedComponent = () => {
    const router = useRouter(accountSettingsRoutes(), ['/settings/user'], true);
    return (
      <BaseProvider baseUrl={'http://localhost/'} token={''}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  };

  beforeEach(() => {
    cy.mount(
      <Container sx={{ display: 'flex', height: '100vh' }}>
        <WrappedComponent />
      </Container>
    );
  });

  it('shows user settings page', () => {
    cy.contains('User Settings Page').should('exist');
  });
});

describe('Integration Settings', () => {
  const WrappedComponent = () => {
    const router = useRouter(accountSettingsRoutes(), ['/settings/integrations'], true);
    return (
      <BaseProvider baseUrl={'http://localhost/'} token={''}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  };

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/account-settings/integrations', () => {
        return HttpResponse.json({ connectorTypes: ConnectorTypesData, userConnectors: UserConnectorTypesData });
      }),
      http.post('http://localhost/account-settings/integrations/add-connector', () => {
        return HttpResponse.json([]);
      }),
      http.put('http://localhost/account-settings/integrations', () => {
        return HttpResponse.json([]);
      }),
      http.delete('http://localhost/account-settings/integrations', () => {
        return HttpResponse.json([]);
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

  it('shows integration settings page', () => {
    cy.contains(
      'Integrations require an accreditation / agreement with the lender. Please speak to your Nodifi representative to discuss how to obtain accreditation.'
    ).should('exist');
    cy.contains('Lenders').should('exist');
    cy.contains('Other Integrations').should('exist');
    cy.contains('API Status').should('exist');
    cy.contains('Disabled').should('exist');
    cy.contains('Enabled').should('exist');
  });

  it('shows integration settings page drawer', () => {
    cy.contains('Disabled').click();
    cy.contains('Integration Settings').should('exist');
    cy.contains('Application Types Supported').should('exist');
    cy.contains('Type').should('exist');
    cy.contains('Secured').should('exist');
    cy.contains('Unsecured').should('exist');
    cy.contains('Consumer').should('exist');
    cy.contains('Commercial').should('exist');
    cy.contains('Credentials').should('exist');
    cy.contains('How to obtain credentials').should('exist');
    cy.contains('Cancel').should('exist');
    cy.contains('Save').should('exist');
  });

  it('show validation error for credentials form', () => {
    cy.contains('Disabled').click();
    cy.contains('Save').should('exist');
    cy.contains('Save').click();
    cy.contains('is Required').should('exist');
  });

  it('shows delete integration modal', () => {
    cy.contains('Enabled').click();
    cy.contains('Update').should('exist');
    cy.contains('Disabled Integration').should('exist');
    cy.contains('Disabled Integration').click();
    cy.contains('Disable Integration?').should('exist');
    cy.contains('Are you sure you want to disable this integration?').should('exist');
    cy.contains('Delete').should('exist');
  });
});

describe('Group Settings', () => {
  const WrappedComponent = () => {
    const router = useRouter(accountSettingsRoutes(), ['/settings/group'], true);
    return (
      <BaseProvider baseUrl={'http://localhost/'} token={''}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  };

  beforeEach(() => {
    cy.mount(
      <Container sx={{ display: 'flex', height: '100vh' }}>
        <WrappedComponent />
      </Container>
    );
  });

  it('shows group settings page', () => {
    cy.contains('Group Settings Page').should('exist');
  });
});
