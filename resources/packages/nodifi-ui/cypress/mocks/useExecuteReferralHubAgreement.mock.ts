import { referralHubAgreement } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useExecuteReferralHubAgreement = [
  http.post('http://localhost/referral-hubs/:id/agreement/execute', () => {
    return HttpResponse.json(referralHubAgreement.get.activeAgreement);
  }),
];
