import { HttpResponse, http } from 'msw';
import { application, loanDetails } from '../fixtures';

export const useGetLoanSpecificDetails = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/loan-details`, () => {
    return HttpResponse.json(loanDetails.get);
  }),
];
