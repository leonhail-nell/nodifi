import { application, creditPapers } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useCreditPapers = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/credit-papers`, () => {
    return HttpResponse.json(creditPapers.get);
  }),
];
