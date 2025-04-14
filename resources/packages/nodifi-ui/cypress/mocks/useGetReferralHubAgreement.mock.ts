import { http, HttpResponse } from 'msw';
import { referralHubAgreement } from '../fixtures';

export const useGetReferralHubAgreement = [
  http.get('http://localhost/referral-hubs/:id/agreement', () => {
    return HttpResponse.json(referralHubAgreement.get.activeAgreement);
  }),
];
