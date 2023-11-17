import { BrokerHub, commercialResources, consumerResources } from '@/features';
import { MockClient, withBaseProviders } from '@/utils';
import { MemoryRouter } from 'react-router-dom';

describe('BrokerHub', () => {
  const client = new MockClient().mockEndpoint('get', 'run/broker-bible', {
    data: [...consumerResources, ...commercialResources],
  });

  const WrappedComponent = withBaseProviders(
    () => (
      <MemoryRouter initialEntries={['/broker-hub']}>
        <BrokerHub />
      </MemoryRouter>
    ),
    client
  );

  beforeEach(() => cy.mount(<WrappedComponent />));

  it('renders with lender data', () => {
    cy.get('#assetFinanceLink').click();

    cy.contains('Please select a loan to view:').should('exist');
    cy.get('#consumerAssetLink').should('exist');
    cy.get('#commercialAssetLink').should('exist');
    cy.get('#personalLoanLink').should('exist');
    cy.get('#businessFundingLink').should('exist');

    cy.get('#consumerAssetLink').click();
    cy.get('#loanTypeOption').should('contain.text', 'Consumer Asset');
    cy.get('div.lender-card').should('have.length', 3);
    cy.get('div.lender-logo').should('have.class', 'lender-logo-anz');

    cy.get('#loanTypeOption').click();
    cy.get(`[data-value="Commercial Asset"]`).click();
    cy.get('#loanTypeOption').should('contain.text', 'Commercial Asset');
    cy.get('div.lender-card').should('have.length', 1);
    cy.get('div.lender-logo').should('have.class', 'lender-logo-angle');

    cy.get('#loanTypeOption').click();
    cy.get(`[data-value="Personal Loan"]`).click();
    cy.get('#loanTypeOption').should('contain.text', 'Personal Loan');
    cy.get('div.lender-card').should('have.length', 0);

    cy.get('#loanTypeOption').click();
    cy.get(`[data-value="Business Funding"]`).click();
    cy.get('#loanTypeOption').should('contain.text', 'Business Funding');
    cy.get('div.lender-card').should('have.length', 0);
  });
});
