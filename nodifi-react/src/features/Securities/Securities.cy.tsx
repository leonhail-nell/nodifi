import { Securities } from '@/features';
import { BaseProvider } from '@/providers';
import { SecuritiesFactory } from '@/utils/Factories';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

describe('Securities', () => {
  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <Securities />
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/securities/69a93505-8f2b-4bc1-8dd5-0f1539660770', () => {
        return HttpResponse.json(SecuritiesFactory.createMany(5));
      }),
      http.get('http://localhost/securities/69a93505-8f2b-4bc1-8dd5-0f1539660770/*', () => {
        return HttpResponse.json({ ...SecuritiesFactory.create() });
      }),
    ]);
  });

  beforeEach(() =>
    cy.mount(
      <MemoryRouter initialEntries={['/securities/69a93505-8f2b-4bc1-8dd5-0f1539660770']}>
        <WrappedComponent />
      </MemoryRouter>
    )
  );

  it('renders with a list of securities', () => {
    cy.get('#securities-table').should('exist');
    cy.get('#securities-table').find('tbody').find('tr').should('have.length', 10);
  });

  describe('Edit Security', () => {
    before(() => {
      cy.mockEndpoint([
        http.get('http://localhost/securities/69a93505-8f2b-4bc1-8dd5-0f1539660770', () => {
          return HttpResponse.json(SecuritiesFactory.createMany(5));
        }),
        http.get('http://localhost/securities/69a93505-8f2b-4bc1-8dd5-0f1539660770/*', () => {
          return HttpResponse.json({ ...SecuritiesFactory.create(), vendorType: 'Dealer' });
        }),
      ]);
    });
    it('can edit security', () => {
      cy.get('#securities-table').find('tbody').find('tr').first().click();
      cy.contains('Security Details').should('exist');
      cy.contains('Vendor Details').should('exist');
      cy.get('[data-testid="security-vendor-found"]').should('exist');
      cy.get('[data-testid="security-vendor-type"]').should('exist');
      cy.get('[data-testid="security-vendor-found-no"]').click();
      cy.get('[data-testid="security-vendor-business"]').should('not.exist');
      cy.get('[data-testid="security-name"]').should('not.exist');
      cy.get('[data-testid="security-phone"]').should('not.exist');
      cy.get('[data-testid="security-email"]').should('not.exist');
      cy.get('[data-testid="security-address"]').should('not.exist');
      cy.get('[data-testid="security-vendor-found-yes"]').click();
      cy.get('[data-testid="security-name"]').should('exist');
      cy.get('[data-testid="security-phone"]').should('exist');
      cy.get('[data-testid="security-email"]').should('exist');
      cy.get('[data-testid="security-address"]').should('exist');
      cy.get('[data-testid="security-vendor-type-Dealer"]').click();
      cy.get('[data-testid="security-vendor-business"]').should('exist');
      cy.get('[data-testid="security-vendor-type-Private"]').click();
      cy.get('[data-testid="security-vendor-business"]').should('not.exist');
      cy.contains('Security Details').should('exist');
      cy.contains('Purchase Price').should('exist');
      cy.contains('Additional Information').should('exist');
    });
  });
});
