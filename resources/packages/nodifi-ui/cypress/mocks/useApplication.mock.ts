import { http, HttpResponse } from 'msw';
import { application } from '../fixtures';

export const useApplication = [
  http.get(`http://localhost/applications/${application.get.guid}`, () => {
    return HttpResponse.json(application.get);
  }),
];
