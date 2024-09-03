import { useRouter } from '@/hooks';
import { BaseProvider } from '@/providers';
import { nodifiToolsRoutes } from '@/routes';
import { HttpResponse, http } from 'msw';
import { RouterProvider } from 'react-router-dom';
import { userData } from '../SimpleKYC/SimpleKYC.fixtures';

describe('MyCRM Tools', () => {
  const WrappedComponent = () => {
    const router = useRouter(nodifiToolsRoutes(), ['/tools'], true);

    return (
      <BaseProvider apiUrl={'http://localhost/'} token={''}>
        <RouterProvider router={router} />
      </BaseProvider>
    );
  };

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(userData);
      }),
    ]);
  });

  beforeEach(() => {
    return cy.mount(<WrappedComponent />);
  });

  it('renders with each navigation card visible for the MyCRM Tools section', () => {
    cy.get('#glassGuide').should('exist');
    cy.get('#abnLookup').should('exist');
    cy.get('#servicingCalculator').should('exist');
    cy.get('#equifaxReports').should('exist');
    cy.get('#payCalculator').should('exist');
    cy.get('#propertyDevelopment').should('exist');
    cy.get('#weightedLease').should('exist');
    cy.get('#statementPosition').should('exist');
    cy.get('#basProfit').should('exist');
  });
});
