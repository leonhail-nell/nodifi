import { application, submissionAcknowledgements } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetSubmissionAcknowledgements = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/submission-acknowledgements`, () => {
    return HttpResponse.json(submissionAcknowledgements.get.initial);
  }),
];
