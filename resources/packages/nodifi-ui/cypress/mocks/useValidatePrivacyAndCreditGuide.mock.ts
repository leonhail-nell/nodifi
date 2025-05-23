import { http, HttpResponse } from 'msw';
import { application, person } from '../fixtures';

export const useValidatePrivacyAndCreditGuide = [
  http.get(
    `http://localhost/applications/${application.get.guid}/enablement/privacy-credit-guide/${person.initial.id}/validate`,
    () => {
      return HttpResponse.json();
    }
  ),
];
