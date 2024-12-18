import { application } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useCreateApplication = [
  http.post('http://localhost/applications', () => {
    return HttpResponse.json(application.get);
  }),
];
