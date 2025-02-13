import { application, business } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useBusiness = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/businesses/${business.get.id}`, () => {
    return HttpResponse.json(business.get);
  }),
];
