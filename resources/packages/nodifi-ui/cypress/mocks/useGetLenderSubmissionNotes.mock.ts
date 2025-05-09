import { HttpResponse, http } from 'msw';
import { application } from '../fixtures';

export const useGetLenderSubmissionNotes = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/lender-submission-notes`, () => {
    return HttpResponse.json({
        "lenderNotes": "Lender notes content"
    });
  }),
];
