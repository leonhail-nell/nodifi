import { HttpResponse, http } from 'msw';
import { loanCalculator } from '../fixtures';

export const useCreateLoanCalculator = [
  http.post(`http://localhost/loan-calculators`, () => {
    return HttpResponse.json(loanCalculator.get);
  }),
];
