import { TaxInvoiceRequest } from '@/features';
import { BaseProvider } from '@/providers';
import { CustomerDataFactory, LenderDataFactory, UserDataFactory, UserListDataFactory } from '@/utils/Factories';
import { HttpResponse, http } from 'msw';

describe('TaxInvoiceRequest', () => {
  const WrappedComponent = () => (
    <BaseProvider baseUrl={'http://localhost/'} token={''}>
      <TaxInvoiceRequest applicationGuid="69a93505-8f2b-4bc1-8dd5-0f1539660770" />
    </BaseProvider>
  );

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/users/accessible-users', () => {
        return HttpResponse.json([UserListDataFactory.testAdmin().create(), UserListDataFactory.testUser().create()]);
      }),
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json(UserDataFactory.testAdmin().create());
      }),
      http.get('http://localhost/documents/lenders', () => {
        return HttpResponse.json([...LenderDataFactory.createMany(5), LenderDataFactory.exampleLender().create()]);
      }),
      http.get('http://localhost/documents/tax-invoice-request/customer', () => {
        return HttpResponse.json(CustomerDataFactory.person().withAddress().create({ name: 'Jason Argonaut' }));
      }),
    ]);
  });

  beforeEach(() => cy.mount(<WrappedComponent />));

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
    cy.contains('Example Lender').click();

    cy.get('#taxInvoiceRequestDeliveryToType').should('have.value', 'Customer');
    cy.get('#taxInvoiceRequestDeliveryToAddress').should('have.value', '123 Fake Street, Adelaide, SA 5000');

    cy.get('#invoiceToLine1').should('contain.text', 'Example Lender Pty Ltd');
    cy.get('#invoiceToLine2').should('contain.text', 'Level 1A/262 Marion Rd, Netley SA 5037');
    cy.get('#invoiceToLine3').should('not.exist');

    cy.get('#deliveryToLine1').should('contain.text', 'Jason Argonaut');
    cy.get('#deliveryToLine2').should('contain.text', '123 Fake Street, Adelaide, SA 5000');
    cy.get('#deliveryToLine3').should('not.exist');
  });
});
