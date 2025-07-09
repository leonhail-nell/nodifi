import { http, HttpResponse } from 'msw';
import { application } from '../fixtures';

export const useCreateCreditPaperApplication = [
  http.post('http://localhost/applications', () => {
    return HttpResponse.json(application.get);
  }),
];
