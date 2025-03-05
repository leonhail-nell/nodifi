import { application } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGenerateBrokerAcknowledgement = [
  http.post(
    `http://localhost/applications/${application.get.guid}/enablement/broker-acknowledgement/recipients/243858675221446656/generate`,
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
];
