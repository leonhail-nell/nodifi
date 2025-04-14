import { HttpResponse, http } from 'msw';
import { application, people } from '../fixtures';

export const usePeople = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree/people/attached`, () => {
    return HttpResponse.json(people.get);
  }),
];
