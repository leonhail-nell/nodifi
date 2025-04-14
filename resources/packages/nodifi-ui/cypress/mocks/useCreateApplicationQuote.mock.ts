import { HttpResponse, http } from 'msw';
import { application, applicationQuote } from '../fixtures';

export const useCreateApplicationQuote = [
  http.post(`http://localhost/applications/${application.get.guid}/enablement/quotes`, () => {
    return HttpResponse.json(applicationQuote.get.loanCalculator);
  }),
];
