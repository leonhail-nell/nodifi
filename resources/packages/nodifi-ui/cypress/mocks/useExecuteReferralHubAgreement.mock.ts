import { http, HttpResponse } from 'msw';
import { referralHubAgreement } from '../fixtures';

export const useExecuteReferralHubAgreement = [
  http.post('http://localhost/referral-hubs/:id/agreement/execute', () => {
    return HttpResponse.json(referralHubAgreement.get.activeAgreement);
  }),
];
