import { application, expenses } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useEditMonthlyLivingExpenses = [
  http.patch(`http://localhost/applications/${application.get.guid}/forms/expenses/living`, () => {
    return HttpResponse.json(expenses.patch);
  }),
];
