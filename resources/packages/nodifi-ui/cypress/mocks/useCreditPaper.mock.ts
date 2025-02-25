import { application, creditPaper, creditPapers } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useCreditPaper = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/credit-papers/${creditPaper.get.id}`, () => {
    return HttpResponse.json(creditPaper.get);
  }),
];
