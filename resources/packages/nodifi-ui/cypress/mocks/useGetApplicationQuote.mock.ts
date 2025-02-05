import { application, applicationQuote } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetApplicationQuote = [
  http.get(
    `http://localhost/applications/${application.get.guid}/enablement/quotes/${applicationQuote.get.loanCalculator.id}`,
    () => {
      return HttpResponse.json(applicationQuote.get.loanCalculator);
    }
  ),
];
