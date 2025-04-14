import { HttpResponse, http } from 'msw';
import { application, recipients } from '../fixtures';

export const useGetPrivacyAndCreditGuideRecipients = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/privacy-recipients`, () => {
    return HttpResponse.json(recipients.get);
  }),
];
