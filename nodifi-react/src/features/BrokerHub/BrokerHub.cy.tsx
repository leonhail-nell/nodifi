import { BrokerHub } from '@/features';
import { BaseProvider } from '@/providers';
import { Container } from '@mui/material';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';
import { data } from './BrokerHub.fixtures';

describe('BrokerHub Lender Resources SalesForce Embed', () => {
  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <MemoryRouter initialEntries={['/broker-hub/lender-resources?embed="salesforce"']}>
        <BrokerHub />
      </MemoryRouter>
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/lender-resources/broker-bible', () => {
        return HttpResponse.json({ data });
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

  it('hide the back to broker hub button when access to saleforce canvas', () => {
    cy.get('[data-testid="NavigationBackButton"]').should('not.exist');
  });
});

describe('BrokerHub', () => {
  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <MemoryRouter initialEntries={['/broker-hub']}>
        <BrokerHub />
      </MemoryRouter>
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/lender-resources/broker-bible', () => {
        return HttpResponse.json({ data });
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

  it('renders with lender data', () => {
    cy.get('#assetFinanceLink').click();

    cy.contains('Please select a loan to view:').should('exist');
    cy.get('#consumerAssetLink').should('exist');
    cy.get('#commercialAssetLink').should('exist');
    cy.get('#personalLoanLink').should('exist');
    cy.get('#businessFundingLink').should('exist');

    cy.get('#consumerAssetLink').click();
    cy.get('#loanTypeOption').should('contain.text', 'Consumer Asset');
    cy.get('div.lender-card').should('have.length', 14);

    cy.get('#loanTypeOption').click();
    cy.get(`[data-value="Commercial Asset"]`).click();
    cy.get('#loanTypeOption').should('contain.text', 'Commercial Asset');
    cy.get('div.lender-card').should('have.length', 20);

    cy.get('#loanTypeOption').click();
    cy.get(`[data-value="Personal Loan"]`).click();
    cy.get('#loanTypeOption').should('contain.text', 'Unsecured Consumer');

    cy.get('#loanTypeOption').click();
    cy.get(`[data-value="Business Funding"]`).click();
    cy.get('#loanTypeOption').should('contain.text', 'Unsecured Business Funding');
    cy.get('div.lender-card').should('have.length', 10);
  });

  it('renders lender resources and can search lenders and contacts', () => {
    cy.get('[data-testid="lenderResoucesLink"]').click();
    cy.get('.lender-logo').should('have.length', 36);

    cy.get('#SearchField').type('Azora');
    cy.get('.lender-logo').should('have.length', 1);
    cy.get('.lender-logo').click();
    cy.contains('AZORA Resources').should('exist');

    cy.contains('Individual Contacts').click();
    cy.get('.state').should('have.length', 9);
    cy.get('#SearchField').type('Gary');
    cy.get('.state').should('have.length', 2);
  });
});
