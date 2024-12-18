import { brokerHubRoutes } from '@/routes';

describe('BrokerHub', () => {
  beforeEach(() => {
    cy.mountRouterComponentWithContainer({
      routeObject: brokerHubRoutes,
      initialRoute: '/broker-hub',
      containerProps: { sx: { display: 'flex', height: '100vh' } },
    });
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
    cy.getByData('lenderResoucesLink').click();
    cy.get('.lender-logo').should('have.length', 36);

    cy.getByData('searchField').find('input').clear().type('Azora');
    cy.get('.lender-logo').should('have.length', 1);
    cy.get('.lender-logo').click();
    cy.contains('AZORA Resources').should('exist');

    cy.contains('Individual Contacts').click();
    cy.get('.state').should('have.length', 9);
    cy.getByData('searchField').find('input').clear().type('Gary');
    cy.get('.state').should('have.length', 2);
  });

  it('hide the back to broker hub button when access to saleforce canvas', () => {
    cy.mountRouterComponentWithContainer({
      routeObject: brokerHubRoutes,
      initialRoute: '/broker-hub/lender-resources?embed="salesforce"',
      containerProps: { sx: { display: 'flex', height: '100vh' } },
    });

    cy.getByData('NavigationBackButton').should('not.exist');
  });
});
