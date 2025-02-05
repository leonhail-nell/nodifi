import { application, applicationQuote } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useCreateApplicationQuote = [
  http.post(`http://localhost/applications/${application.get.guid}/enablement/quotes`, () => {
    return HttpResponse.json(applicationQuote.get.loanCalculator);
  }),
];
