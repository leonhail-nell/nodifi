import { HttpResponse, http } from 'msw';
import { application, income, person } from '../fixtures';

export const useIncome = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.initial.id}/incomes/${income.get.id}`,
    () => {
      return HttpResponse.json(income.get);
    }
  ),
];
