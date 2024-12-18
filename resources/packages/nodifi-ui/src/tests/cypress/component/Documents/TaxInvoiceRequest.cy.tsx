import { applicationRoutes } from '@/routes';
import { application } from '@cy/fixtures';

describe('TaxInvoiceRequest', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: applicationRoutes,
      initialRoute: `/v2/applications/${application.get.guid}/generate-documents/tax-invoice-request`,
    });
  });

  it('renders with customer selected', () => {
    cy.contains('User').click().focused().click();
    cy.contains('testing.user@nodifi.com.au').click();

    cy.contains('please supply a copy of the tax invoice to testing.user@nodifi.com.au').should('exist');
    cy.get('#taxInvoiceRequestInvoiceToType').should('have.value', 'Customer');
    cy.get('#taxInvoiceRequestInvoiceToAddress').should('have.value', '123 Fake Street, Adelaide, SA 5000');
    cy.get('#taxInvoiceRequestDeliveryToType').should('have.value', 'Customer');
    cy.get('#taxInvoiceRequestDeliveryToAddress').should('have.value', '123 Fake Street, Adelaide, SA 5000');

    cy.get('#invoiceToLine1').should('contain.text', 'Jason Argonaut');
    cy.get('#invoiceToLine2').should('contain.text', '123 Fake Street, Adelaide, SA 5000');
    cy.get('#invoiceToLine3').should('not.exist');

    cy.get('#deliveryToLine1').should('contain.text', 'Jason Argonaut');
    cy.get('#deliveryToLine2').should('contain.text', '123 Fake Street, Adelaide, SA 5000');
    cy.get('#deliveryToLine3').should('not.exist');
  });

  it('renders with lender selected', () => {
    cy.contains('Type').click().focused().click();
    cy.contains('Lender').click();
    cy.get('#taxInvoiceRequestInvoiceToLender').click();
    cy.contains('ANZ').click();

    cy.get('#taxInvoiceRequestDeliveryToType').should('have.value', 'Customer');
    cy.get('#taxInvoiceRequestDeliveryToAddress').should('have.value', '123 Fake Street, Adelaide, SA 5000');

    cy.get('#invoiceToLine1').should('contain.text', 'ANZ Bank Limited');
    cy.get('#invoiceToLine2').should('contain.text', '833 Collins Street, Docklands, Victoria, Australia, 3008');
    cy.get('#invoiceToLine3').should('not.exist');

    cy.get('#deliveryToLine1').should('contain.text', 'Jason Argonaut');
    cy.get('#deliveryToLine2').should('contain.text', '123 Fake Street, Adelaide, SA 5000');
    cy.get('#deliveryToLine3').should('not.exist');
  });
});
