import { application, person } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useSendPrivacyAndCreditGuide = [
  http.post(`http://localhost/applications/${application.get.guid}/enablement/send-privacy-policy/${person.get.id}`, () => {
    return HttpResponse.json();
  }),
];
