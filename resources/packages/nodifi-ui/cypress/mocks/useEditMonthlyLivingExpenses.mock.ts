import { HttpResponse, http } from 'msw';
import { application, expenses } from '../fixtures';

export const useEditMonthlyLivingExpenses = [
  http.patch(`http://localhost/applications/${application.get.guid}/forms/expenses/living`, () => {
    return HttpResponse.json(expenses.patch);
  }),
];
