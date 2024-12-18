import { application, person } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const usePerson = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/people/${person.get.id}`, () => {
    return HttpResponse.json(person.get);
  }),
  http.patch(`http://localhost/applications/${application.get.guid}/forms/people/${person.get.id}`, () => {
    return HttpResponse.json(person.patch);
  }),
];
