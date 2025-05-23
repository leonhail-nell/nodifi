import { HttpResponse, http } from 'msw';
import { application, person } from '../fixtures';

export const usePerson = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/people/${person.initial.id}`, () => {
    return HttpResponse.json(person.initial);
  }),
  http.patch(`http://localhost/applications/${application.get.guid}/forms/people/${person.initial.id}`, () => {
    return HttpResponse.json(person.patch);
  }),
];
