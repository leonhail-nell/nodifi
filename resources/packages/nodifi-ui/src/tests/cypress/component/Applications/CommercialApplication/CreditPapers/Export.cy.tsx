import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumApplicantType,
  NodifiEnumValuesApplicationType,
  NodifiEnumValuesLoanType,
} from '@/types/enums';
import { application, creditPaper } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

describe('Export Page', () => {
  beforeEach(() => {
    cy.worker([
      http.get(`http://localhost/applications/${application.get.guid}`, () => {
        return HttpResponse.json({
          ...application.get,
          applicationType: NodifiEnumValuesApplicationType.CommercialLending,
          applicantType: NodifiEnumApplicantType.Business,
          applicationFormType: EnumsApplicationsApplicationFormType.Commercial,
          isCommercial: true,
          loan: {
            ...application.get.loan,
            loanType: NodifiEnumValuesLoanType.Unknown,
          },
        });
      }),
      http.get(
        `http://localhost/applications/${application.get.guid}/forms/credit-papers/${creditPaper.get.id}/export`,
        () => {
          // This is a minimal PDF content that is enough to render the PDF embed object element
          const pdfContent =
            '%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n3 0 obj<</Type/Page/MediaBox[0 0 3 3]/Parent 2 0 R>>endobj\ntrailer<</Size 4/Root 1 0 R>>\n%%EOF';

          return HttpResponse.arrayBuffer(new TextEncoder().encode(pdfContent).buffer, {
            headers: {
              'Content-Type': 'application/pdf',
            },
          });
        }
      ),
    ]);
  });

  it('can render the embed pdf page', () => {
    cy.navigateTo(`/v2/applications/${application.get.guid}/commercial/credit-papers/${creditPaper.get.id}/export`);

    cy.contains('Content').should('exist');
    cy.contains('Download PDF').should('exist');

    cy.getByData('pdf-embed').should('exist');
  });
});
