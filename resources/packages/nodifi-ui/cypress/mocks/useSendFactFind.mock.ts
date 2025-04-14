import { http, HttpResponse } from 'msw';
import { application } from '../fixtures';

export const useSendFactFind = [
  http.post(`http://localhost/applications/${application.get.guid}/enablement/invite-applicant`, () => {
    return HttpResponse.json();
  }),
];
