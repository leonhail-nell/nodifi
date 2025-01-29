import { referralHubAgreement } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useGetReferralHubAgreement = [
  http.get('http://localhost/referral-hubs/:id/agreement', () => {
    return HttpResponse.json(referralHubAgreement.get.activeAgreement);
  }),
];
