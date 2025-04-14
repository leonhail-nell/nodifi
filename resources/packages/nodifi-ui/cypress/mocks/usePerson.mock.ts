import { HttpResponse, http } from 'msw';
import { application, person } from '../fixtures';

export const usePerson = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/people/${person.get.id}`, () => {
    return HttpResponse.json(person.get);
  }),
  http.patch(`http://localhost/applications/${application.get.guid}/forms/people/${person.get.id}`, () => {
    return HttpResponse.json(person.patch);
  }),
];
