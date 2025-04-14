import { HttpResponse, http } from 'msw';
import { application, expenses } from '../fixtures';

export const useMonthlyLivingExpenses = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/expenses/living`, () => {
    return HttpResponse.json(expenses.get);
  }),
];
