import { addresses, application, person } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const usePersonAddresses = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/people/${person.get.id}/addresses`, () => {
    return HttpResponse.json(addresses.initial);
  }),
  http.post(`http://localhost/applications/${application.get.guid}/forms/people/${person.get.id}/addresses`, () => {
    return HttpResponse.json(addresses.patch);
  }),
];
