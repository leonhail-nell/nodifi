import { http, HttpResponse } from 'msw';
import { application, person } from '../fixtures';

export const useSendPrivacyAndCreditGuide = [
  http.post(
    `http://localhost/applications/${application.get.guid}/enablement/send-privacy-policy/${person.initial.id}`,
    () => {
      return HttpResponse.json();
    }
  ),
];
