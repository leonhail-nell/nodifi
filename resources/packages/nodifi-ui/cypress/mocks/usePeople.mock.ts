import { application, people } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const usePeople = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree/people/attached`, () => {
    return HttpResponse.json(people.get);
  }),
];
