import { TaxInvoiceRequest } from '@/features';
import { MockClient, withBaseProviders } from '@/utils';
import { AdminUser, ExampleLenders, PersonCustomer, TestUsers } from '@/utils/http/fixtures';

describe('TaxInvoiceRequest', () => {
  const client = new MockClient()
    .mockEndpoint('get', 'users/accessible-users', TestUsers)
    .mockEndpoint('get', 'users/current-user', AdminUser)
    .mockEndpoint('get', 'documents/tax-invoice-request/lenders', ExampleLenders)
    .mockEndpoint('get', 'documents/tax-invoice-request/customer', PersonCustomer);

  const WrappedComponent = withBaseProviders(
    () => <TaxInvoiceRequest applicationGuid="69a93505-8f2b-4bc1-8dd5-0f1539660770" />,
    client
  );

  beforeEach(() => cy.mount(<WrappedComponent />));

  it('renders with customer selected', () => {
    cy.contains('User').click().focused().click();
    cy.contains('testing.tenant_app_manager@nodifi.com.au').click();

    cy.contains('please supply a copy of the tax invoice to testing.tenant_app_manager@nodifi.com.au').should('exist');
    cy.get('#taxInvoiceRequestInvoiceToType').should('have.value', 'Customer');
    cy.get('#taxInvoiceRequestInvoiceToAddress').should(
      'have.value',
      '6 Halton Place, Balcatta, Western Australia, Australia, 6021'
    );
    cy.get('#taxInvoiceRequestDeliveryToType').should('have.value', 'Customer');
    cy.get('#taxInvoiceRequestDeliveryToAddress').should(
      'have.value',
      '6 Halton Place, Balcatta, Western Australia, Australia, 6021'
    );

    cy.get('#invoiceToLine1').should('contain.text', 'Jason Argonaut');
    cy.get('#invoiceToLine2').should('contain.text', '6 Halton Place, Balcatta, Western Australia, Australia, 6021');
    cy.get('#invoiceToLine3').should('not.exist');

    cy.get('#deliveryToLine1').should('contain.text', 'Jason Argonaut');
    cy.get('#deliveryToLine2').should('contain.text', '6 Halton Place, Balcatta, Western Australia, Australia, 6021');
    cy.get('#deliveryToLine3').should('not.exist');
  });

  it('renders with lender selected', () => {
    cy.contains('Type').click().focused().click();
    cy.contains('Lender').click();
    cy.get('#taxInvoiceRequestInvoiceToLender').click();
    cy.contains('Lender 2').click();

    cy.get('#taxInvoiceRequestDeliveryToType').should('have.value', 'Customer');
    cy.get('#taxInvoiceRequestDeliveryToAddress').should(
      'have.value',
      '6 Halton Place, Balcatta, Western Australia, Australia, 6021'
    );

    cy.get('#invoiceToLine1').should('contain.text', 'Lender 2 Pty Ltd');
    cy.get('#invoiceToLine2').should('contain.text', '456 Some Road, Adelaide, South Australia, 5000');
    cy.get('#invoiceToLine3').should('not.exist');

    cy.get('#deliveryToLine1').should('contain.text', 'Jason Argonaut');
    cy.get('#deliveryToLine2').should('contain.text', '6 Halton Place, Balcatta, Western Australia, Australia, 6021');
    cy.get('#deliveryToLine3').should('not.exist');
  });
});
