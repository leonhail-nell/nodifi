import { HttpResponse, http } from 'msw';
import { application, applicationQuote } from '../fixtures';

export const useGetApplicationQuote = [
  http.get(
    `http://localhost/applications/${application.get.guid}/enablement/quotes/${applicationQuote.get.loanCalculator.id}`,
    () => {
      return HttpResponse.json(applicationQuote.get.loanCalculator);
    }
  ),
];
