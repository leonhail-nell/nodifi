import { referralHubAgreements } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useGetReferralHubAgreements = [
  http.get('http://localhost/referral-hubs/owned/agreements', () => {
    return HttpResponse.json(referralHubAgreements.get);
  }),
];
