import { application, incomes, person } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useUpdateIncome = [
  http.patch(
      `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.get.id}/incomes/${incomes.get.currentIncomes.at(0)?.id}`,
      () => {
        return HttpResponse.json(incomes.get);
      }
    )
];
