import { application } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useApplication = [
  http.get(`http://localhost/applications/${application.get.guid}`, () => {
    return HttpResponse.json(application.get);
  }),
];
