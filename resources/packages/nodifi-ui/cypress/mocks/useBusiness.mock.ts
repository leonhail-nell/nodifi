import { HttpResponse, http } from 'msw';
import { application, business } from '../fixtures';

export const useBusiness = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/businesses/${business.get.id}`, () => {
    return HttpResponse.json(business.get);
  }),
];
