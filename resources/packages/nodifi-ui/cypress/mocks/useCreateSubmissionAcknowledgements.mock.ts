import { application } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useCreateSubmissionAcknowledgements = [
  http.post(`http://localhost/applications/${application.get.guid}/enablement/submission-acknowledgements`, () => {
    return HttpResponse.json([]);
  }),
];
