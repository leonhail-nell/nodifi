import { HttpResponse, http } from 'msw';
import { application, business } from '../fixtures';

export const useBusiness = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/businesses/${business.initial.id}`, () => {
    return HttpResponse.json(business.initial);
  }),
];
