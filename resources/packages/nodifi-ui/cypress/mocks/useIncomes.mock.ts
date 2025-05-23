import { HttpResponse, http } from 'msw';
import { application, incomes, person } from '../fixtures';

export const useIncomes = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.initial.id}`, () => {
    return HttpResponse.json(incomes.initial);
  }),
  http.post(
    `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.initial.id}/incomes`,
    () => {
      return HttpResponse.json(incomes.post);
    }
  ),
  http.patch(
    `http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.initial.id}/incomes`,
    () => {
      return HttpResponse.json(incomes.patch);
    }
  ),
];
