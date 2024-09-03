import { useRouter } from '@/hooks';
import { BaseProvider } from '@/providers';
import { simpleKYCRoutes } from '@/routes';
import { HttpResponse, http } from 'msw';
import { RouterProvider } from 'react-router-dom';
import {
  connectorsData,
  entitySearchData,
  generateAppFromSKYCData,
  generateSKYCData,
  individualSKYCData,
  initialData,
  userData,
} from './SimpleKYC.fixtures';

describe('SimpleKYC', () => {
  const WrappedComponent = () => {
    const router = useRouter(simpleKYCRoutes(), ['/simplekyc'], true);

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
      http.get(`http://localhost/connectors?users[]=3`, () => {
        return HttpResponse.json(connectorsData);
      }),
      http.get('http://localhost/kyc?filter[per_page]=20', () => {
        return HttpResponse.json(initialData);
      }),
      http.get('http://localhost/kyc/1C5vU1AdKfXh4BJxkraJ9J', () => {
        return HttpResponse.json(individualSKYCData);
      }),
      http.post('http://localhost/kyc/search', () => {
        return HttpResponse.json(entitySearchData);
      }),
      http.post('http://localhost/kyc/1ByrcUPpkpFvSsXTwY8jh3/applications', () => {
        return HttpResponse.json(generateAppFromSKYCData);
      }),
      http.post('http://localhost/kyc', () => {
        return HttpResponse.json(generateSKYCData);
      }),
    ]);
  });

  beforeEach(() => {
    cy.mount(<WrappedComponent />);
  });

  it('Renders results table page', () => {
    cy.contains('Boachin Pty Ltd').should('exist');
    cy.get('[placeholder="Search"]').type('Boachin');
    cy.contains('AMERICAN EXPRESS INTERNATIONAL INC').should('not.exist');
    cy.get('[data-testid="MoreVertIcon"]').filter(':visible').click();
    cy.contains('Generate Application').filter(':visible').click();
    cy.contains('Select Application Group').should('exist');
  });

  it('Renders tree view page', () => {
    cy.contains('Boachin Pty Ltd').should('exist');
    cy.get('[placeholder="Search"]').type('Boachin');
    cy.contains('AMERICAN EXPRESS INTERNATIONAL INC').should('not.exist');
    cy.get('[data-testid="MoreVertIcon"]').filter(':visible').click();
    cy.contains('View').filter(':visible').click();
    cy.contains('Running Simple KYC Report').should('exist');
    cy.contains('Simple KYC Report').should('exist');
  });

  it('Renders new report page and can search businesses', () => {
    cy.contains('Report').click();
    cy.contains('New Simple KYC Report').should('exist');
    cy.contains('No Results Found').should('exist');
    cy.get('[placeholder="Search"]').type('AUSTRALIA');
    cy.contains('TESTAR AUSTRALIA PTY LTD').should('exist');
    cy.contains('TESTAR AUSTRALIA PTY LTD').click();
    cy.contains('Review and Generate').should('exist');
    cy.contains('Run and Review').click();
    cy.contains('Run Report').click();
    cy.contains('Running Simple KYC Report').should('exist');
    cy.contains('Simple KYC Report').should('exist');
  });
});
