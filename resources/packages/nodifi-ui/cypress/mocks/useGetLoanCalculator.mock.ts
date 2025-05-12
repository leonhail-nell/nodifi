import { HttpResponse, http } from 'msw';
import { loanCalculator } from '../fixtures';

export const useGetLoanCalculator = [
  http.get(`http://localhost/loan-calculators/${loanCalculator.get.id}`, () => {
    return HttpResponse.json(loanCalculator.get);
  }),
];
