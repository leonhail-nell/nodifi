import { application, income, person } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useIncome = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.get.id}/incomes/${income.get.id}`,
    () => {
      return HttpResponse.json(income.get);
    }
  ),
];
