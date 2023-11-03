import { EnumsDocument } from '@/types/enums';
import { MockClient, withBaseProviders } from '@/utils';
import { useState } from 'react';
import { ListDocuments } from './ListDocuments.component';

describe('ListDocuments', () => {
  const client = new MockClient().mockEndpoint('get', 'documents', [
    EnumsDocument.TaxInvoiceRequest,
    EnumsDocument.CreditProposalDisclosureDocument,
    EnumsDocument.BestInterestDutyDocument,
  ]);

  const WrappedComponent = withBaseProviders(() => {
    const [clicked, setClicked] = useState<string>('');

    return (
      <>
        <>Clicked: {clicked}</>
        <ListDocuments
          applicationGuid="foobar"
          onDocumentClick={(document) => {
            setClicked(document);
          }}
        />
      </>
    );
  }, client);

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
