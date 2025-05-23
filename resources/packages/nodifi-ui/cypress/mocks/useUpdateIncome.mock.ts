import { HttpResponse, http } from 'msw';
import { application, incomes, person } from '../fixtures';

export const useUpdateIncome = [
  http.patch(
    `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.initial.id}/incomes/${incomes.get.currentIncomes.at(0)?.id}`,
    () => {
      return HttpResponse.json(incomes.get);
    }
  ),
];
