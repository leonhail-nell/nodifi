import { application, loanDetails } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetLoanSpecificDetails = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/loan-details`, () => {
    return HttpResponse.json(loanDetails.get);
  }),
];
