import { http, HttpResponse } from 'msw';
import { referralHubAgreement } from '../fixtures';

export const useGetOwnedReferralHubAgreement = [
  http.get('http://localhost/referral-hubs/owned/agreements/:id', () => {
    return HttpResponse.json(referralHubAgreement.get.activeAgreement);
  }),
];
