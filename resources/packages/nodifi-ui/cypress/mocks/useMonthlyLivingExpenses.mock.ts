import { application, expenses } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useMonthlyLivingExpenses = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/expenses/living`, () => {
    return HttpResponse.json(expenses.get);
  }),
];
