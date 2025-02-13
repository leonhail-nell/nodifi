import { application, recipients } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetPrivacyAndCreditGuideRecipients = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/privacy-recipients`, () => {
    return HttpResponse.json(recipients.get);
  }),
];
