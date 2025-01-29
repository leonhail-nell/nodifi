import { referralHubAgreement } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useGetOwnedReferralHubAgreement = [
  http.get('http://localhost/referral-hubs/owned/agreements/:id', () => {
    return HttpResponse.json(referralHubAgreement.get.activeAgreement);
  }),
];
