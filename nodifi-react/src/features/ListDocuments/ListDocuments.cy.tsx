import { BaseProvider } from '@/providers';
import { EnumsDocument } from '@/types/enums';
import { HttpResponse, http } from 'msw';
import { useState } from 'react';
import { ListDocuments } from './ListDocuments.component';

describe('ListDocuments', () => {
  const WrappedComponent = () => {
    const [clicked, setClicked] = useState<string>('');

    return (
      <BaseProvider baseUrl={'http://localhost/'} token={''}>
        <>Clicked: {clicked}</>
        <ListDocuments
          applicationGuid="foobar"
          onDocumentClick={(document) => {
            setClicked(document);
          }}
        />
      </BaseProvider>
    );
  };

  before(() => {
    cy.mockEndpoint([
      http.get('http://localhost/documents', () => {
        return HttpResponse.json([
          EnumsDocument.TaxInvoiceRequest,
          EnumsDocument.CreditProposalDisclosureDocument,
          EnumsDocument.BestInterestDutyDocument,
        ]);
      }),
    ]);
  });

  beforeEach(() => cy.mount(<WrappedComponent />));

  it('displays available documents', () => {
    cy.contains('Select a document template below to generate.').should('exist');
    cy.contains(`Clicked: ${EnumsDocument.TaxInvoiceRequest}`).should('not.exist');
    cy.contains(EnumsDocument.TaxInvoiceRequest).should('exist');
    cy.contains(EnumsDocument.CreditProposalDisclosureDocument).should('not.exist');
    cy.contains(EnumsDocument.BestInterestDutyDocument).should('not.exist');

    cy.contains(EnumsDocument.TaxInvoiceRequest).click();
    cy.contains(`Clicked: ${EnumsDocument.TaxInvoiceRequest}`).should('exist');
  });
});
