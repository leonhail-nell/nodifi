import { application, person } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useValidatePrivacyAndCreditGuide = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/privacy-credit-guide/${person.get.id}/validate`, () => {
    return HttpResponse.json();
  }),
];
