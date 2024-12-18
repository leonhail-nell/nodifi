import { application, incomes, person } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useIncomes = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.get.id}`, () => {
    return HttpResponse.json(incomes.initial);
  }),
  http.post(
    `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.get.id}/incomes`,
    () => {
      return HttpResponse.json(incomes.post);
    }
  ),
  http.patch(
    `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.get.id}/incomes`,
    () => {
      return HttpResponse.json(incomes.patch);
    }
  ),
];
