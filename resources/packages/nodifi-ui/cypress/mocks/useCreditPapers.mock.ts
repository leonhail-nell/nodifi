import { HttpResponse, http } from 'msw';
import { application, creditPapers } from '../fixtures';

export const useCreditPapers = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/credit-papers`, () => {
    return HttpResponse.json(creditPapers.get);
  }),
];
