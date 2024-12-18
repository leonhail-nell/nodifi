import { applicationRoutes } from '@/routes';
import { application, currentUser, lenders } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Brokerage and Origination Fee Invoice', () => {
  beforeEach(() => {
    cy.mountRouterComponent({
      routeObject: applicationRoutes,
      initialRoute: `/v2/applications/${application.get.guid}/generate-documents/brokerage-origination-fee-invoice`,
    });

    cy.window().then((win) => {
      cy.stub(win, 'open').as('windowOpen');
    });
  });

  it('configures a brokerage or origination invoice', () => {
    cy.worker([
      http.get('http://localhost/users/current-user', () => {
        return HttpResponse.json({
          ...currentUser.get,
          user: {
            ...currentUser.get.user,
            defaultGroup: {},
          },
        });
      }),
    ]);

    cy.getByData('page-loader').should('not.exist');

    cy.getByName('brokerageAndOriginationFeeInvoiceForm.lineItemDescription').should('have.value', '');
    cy.getByName('brokerageAndOriginationFeeInvoiceForm.priceIncGst').should('have.value', '');

    cy.autocomplete(
      'brokerageAndOriginationFeeInvoiceForm.lenderSlug',
      lenders.get.map((lender) => ({ label: lender.name, value: lender.slug }))
    );

    cy.radioByName('brokerageAndOriginationFeeInvoiceForm.invoiceType', [
      'Brokerage',
      'Origination',
      'Rebate',
      'Origination',
    ]);

    cy.getByData('brokerageAndOriginationFeeInvoiceForm.invoiceTo-container').within(() => {
      cy.contains('Suggested from setup: Invoice to Customer').should('exist');
    });

    cy.getByName('brokerageAndOriginationFeeInvoiceForm.invoiceDate').clear().type('01012020');
    cy.getByName('brokerageAndOriginationFeeInvoiceForm.invoiceReference').clear().type('#FOO123');

    cy.getByName('brokerageAndOriginationFeeInvoiceForm.lineItemDescription').clear().type('Line Item Description');
    cy.getByName('brokerageAndOriginationFeeInvoiceForm.priceIncGst').clear().type('1001.12');

    cy.getByName('payeeDetailsForm.accountName').clear().type('The TRUST Company (PTAL) Limited');
    cy.getByName('payeeDetailsForm.accountBsb').clear().type('032-002');
    cy.getByName('payeeDetailsForm.accountNumber').clear().type('00000000');

    cy.getByName('brokerageAndOriginationFeeInvoiceForm.invoiceTo').should('have.value', 'Customer');
    cy.getByName('brokerageAndOriginationFeeInvoiceForm.invoiceReference').should('have.value', '#FOO123');
    cy.getByName('brokerageAndOriginationFeeInvoiceForm.lineItemDescription').should(
      'have.value',
      'Line Item Description'
    );
    cy.getByName('brokerageAndOriginationFeeInvoiceForm.priceIncGst').should('have.value', '1,001.12');
    cy.getByName('brokerageAndOriginationFeeInvoiceForm.invoiceDate').should('have.value', '01/01/2020');
    cy.getByName('brokerageAndOriginationFeeInvoiceForm.lenderSlug').should('have.value', 'Wisr');

    cy.getByName('payeeDetailsForm.accountName').should('have.value', 'The TRUST Company (PTAL) Limited');
    cy.getByName('payeeDetailsForm.accountBsb').should('have.value', '032-002');
    cy.getByName('payeeDetailsForm.accountNumber').should('have.value', '00000000');

    cy.clickButton('Download');
    cy.clickButton('Preview');

    cy.get('@windowOpen').should(
      'be.calledWith',
      Cypress.sinon.match((url) => {
        const params = new URLSearchParams(url.split('?')[1]);
        return (
          params.get('applicationGuid') === `${application.get.guid}` &&
          params.get('invoiceType') === 'Origination' &&
          params.get('lenderSlug') === 'wisr' &&
          params.get('invoiceTo') === 'Customer' &&
          params.get('invoiceDate') === '2020-01-01' &&
          params.get('invoiceReference') === '#FOO123' &&
          params.get('lineItemDescription') === 'Line Item Description' &&
          params.get('priceIncGst') === '1001.12'
        );
      }),
      '_blank'
    );
  });
});
