import { HttpResponse, http } from 'msw';
import { addresses, application, person } from '../fixtures';

export const usePersonAddresses = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/people/${person.initial.id}/addresses`, () => {
    return HttpResponse.json(addresses.initial);
  }),
  http.post(`http://localhost/applications/${application.get.guid}/forms/people/${person.initial.id}/addresses`, () => {
    return HttpResponse.json(addresses.patch);
  }),
];
