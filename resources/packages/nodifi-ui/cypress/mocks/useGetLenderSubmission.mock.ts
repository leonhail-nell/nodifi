import { apiSubmissions, application } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetLenderSubmission = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/lender-submissions/*`, () => {
    return HttpResponse.json(apiSubmissions.get[0]);
  }),
];
