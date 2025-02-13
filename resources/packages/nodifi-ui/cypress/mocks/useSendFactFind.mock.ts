import { application } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useSendFactFind = [
  http.post(`http://localhost/applications/${application.get.guid}/enablement/invite-applicant`, () => {
    return HttpResponse.json();
  }),
];
