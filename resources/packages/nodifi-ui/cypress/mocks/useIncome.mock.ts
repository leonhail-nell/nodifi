import { application, incomes, person } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useIncome = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/incomes/people/${person.get.id}/incomes/${incomes.get.currentIncomes[0]?.id}`, () => {
    return HttpResponse.json(incomes.get.currentIncomes[0]);
  }),
];
