import { apiSubmissions, application } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetLenderSubmissions = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/lender-submissions`, () => {
    return HttpResponse.json(apiSubmissions.get);
  }),
];
