import { BrokerageAndOriginationFeeInvoice } from '@/features';
import { BaseProvider } from '@/providers';
import { ApplicationDataFactory, LenderDataFactory, LoanDataFactory } from '@/utils/Factories';
import { HttpResponse, http } from 'msw';

describe('BrokerageAndOriginationFeeInvoice', () => {
  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/documents/brokerage-and-origination-invoice/suggested-target', () => {
        return HttpResponse.json({ target: 'Customer' });
      }),
      http.get('http://localhost/lenders', () => {
        return HttpResponse.json([...LenderDataFactory.createMany(5), LenderDataFactory.exampleLender().create()]);
      }),
      http.get('http://localhost/applications/69a93505-8f2b-4bc1-8dd5-0f1539660770', () => {
        return HttpResponse.json({
          ...ApplicationDataFactory.create(),
          loan: LoanDataFactory.withLenderReference().withOriginationAndBrokerage().create(),
        });
      }),
    ]);
  });

  it('configures a brokerage or origination invoice', () => {
    const handleDownloadStub = cy.stub();
    const handlePreviewStub = cy.stub();

    const WrappedComponent = () => (
      <BaseProvider apiUrl={'http://localhost/'} token={''}>
        <BrokerageAndOriginationFeeInvoice
          onClickPreview={handlePreviewStub}
          onClickDownload={handleDownloadStub}
          application="69a93505-8f2b-4bc1-8dd5-0f1539660770"
        />
      </BaseProvider>
    );

    cy.mount(<WrappedComponent />);

    // Initially, these fields are blank.
    cy.get('#brokerageAndOriginationFeeInvoiceDescription').should('have.value', '');
    cy.get('#brokerageAndOriginationFeeInvoicePrice').should('have.value', '');

    // Set invoice type and check autocomplete fields.
    cy.contains('Suggested from setup:').should('not.exist');
    cy.contains('Origination').click();
    cy.contains('Suggested from setup:').should('not.exist');
    cy.get('#brokerageAndOriginationFeeInvoiceDescription').should(
      'have.value',
      'Origination Fee - Application for Jetski #123'
    );

    // Set the lender and check autocompleted fields.
    cy.contains('Lender').click();
    cy.get('#brokerageAndOriginationFeeInvoiceLender').click();
    cy.contains('Example Lender').click();
    cy.contains('Suggested from setup: Invoice to Customer').should('exist');
    cy.get('#brokerageAndOriginationFeeInvoiceInvoiceTo').should('have.value', 'Customer');

    // Set the "invoice to" and check the autocompleted fields.
    cy.contains('Invoice To').click();
    cy.get('#brokerageAndOriginationFeeInvoiceInvoiceTo').click();
    cy.get('.MuiAutocomplete-popper').contains('Lender').click();
    cy.get('#brokerageAndOriginationFeeInvoiceInvoiceTo').should('have.value', 'Lender');
    cy.contains('Suggested from setup: Invoice to Customer').should('exist');

    // Type in the remaining fields.
    cy.contains('Description').click();
    cy.focused().clear().type('Foo Bar - Baz');
    cy.contains('Invoice Reference').click();
    cy.focused().clear().type('#FOO123');
    cy.contains('Price').click();
    cy.focused().clear().type('1001.12');
    cy.contains('Account Name').click();
    cy.focused().clear().type('HAYDNS TRUST');
    cy.contains('Account BSB').click();
    cy.focused().clear().type('123-456');
    cy.contains('Account Number').click();
    cy.focused().clear().type('12 345 678');
    cy.contains('Invoice Date').click();
    cy.focused().clear().type('01012000');

    // Submit and assert payload.
    cy.contains('Preview')
      .click()
      .then(() => {
        expect(handlePreviewStub).to.be.calledWith({
          invoiceType: 'Origination',
          lenderSlug: 'example-lender',
          invoiceTo: 'Lender',
          invoiceDate: new Date('1/1/2000'),
          invoiceReference: '#FOO123',
          lineItemDescription: 'Foo Bar - Baz',
          accountName: 'HAYDNS TRUST',
          accountBsb: '123-456',
          accountNumber: '12 345 678',
          priceIncGst: '1001.12',
        });
      });
    cy.contains('Download')
      .click()
      .then(() => {
        expect(handleDownloadStub).to.be.calledWith({
          invoiceType: 'Origination',
          lenderSlug: 'example-lender',
          invoiceTo: 'Lender',
          invoiceDate: new Date('1/1/2000'),
          invoiceReference: '#FOO123',
          lineItemDescription: 'Foo Bar - Baz',
          accountName: 'HAYDNS TRUST',
          accountBsb: '123-456',
          accountNumber: '12 345 678',
          priceIncGst: '1001.12',
        });
      });
  });

  it('does not fire events when data is invalid', () => {
    const handleDownloadStub = cy.stub();
    const handlePreviewStub = cy.stub();

    const WrappedComponent = () => (
      <BaseProvider apiUrl={'http://localhost/'} token={''}>
        <BrokerageAndOriginationFeeInvoice
          onClickPreview={handlePreviewStub}
          onClickDownload={handleDownloadStub}
          application="69a93505-8f2b-4bc1-8dd5-0f1539660770"
        />
      </BaseProvider>
    );

    cy.mount(<WrappedComponent />);

    cy.contains('Preview')
      .click()
      .then(() => {
        expect(handlePreviewStub).to.not.be.called;
      });
    cy.contains('Download')
      .click()
      .then(() => {
        expect(handlePreviewStub).to.not.be.called;
      });

    cy.contains('Origination').click();

    cy.contains('Preview')
      .click()
      .then(() => {
        expect(handlePreviewStub).to.not.be.called;
      });
    cy.contains('Download')
      .click()
      .then(() => {
        expect(handlePreviewStub).to.not.be.called;
      });

    cy.contains('Lender').click();
    cy.get('#brokerageAndOriginationFeeInvoiceLender').click();
    cy.contains('Example Lender').click();

    cy.contains('Preview')
      .click()
      .then(() => {
        expect(handlePreviewStub).to.not.be.called;
      });
    cy.contains('Download')
      .click()
      .then(() => {
        expect(handlePreviewStub).to.not.be.called;
      });

    cy.contains('Invoice To').click();
    cy.get('#brokerageAndOriginationFeeInvoiceInvoiceTo').click();
    cy.get('.MuiAutocomplete-popper').contains('Lender').click();
    cy.get('#brokerageAndOriginationFeeInvoiceDate').clear().type('03122021');
    cy.get('#brokerageAndOriginationFeeInvoiceReference').clear().type('#FOO123');
    cy.get('#brokerageAndOriginationFeeInvoiceAccountName').clear().type('#HAYDNS TRUST');
    cy.get('#brokerageAndOriginationFeeInvoiceBsb').clear().type('123-456');
    cy.get('#brokerageAndOriginationFeeInvoiceAccountNumber').clear().type('12 345 678');

    cy.contains('Preview')
      .click()
      .then(() => {
        expect(handlePreviewStub).to.be.called;
      });
    cy.contains('Download')
      .click()
      .then(() => {
        expect(handlePreviewStub).to.be.called;
      });
  });
});
