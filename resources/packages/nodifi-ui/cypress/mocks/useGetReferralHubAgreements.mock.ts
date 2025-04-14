import { http, HttpResponse } from 'msw';
import { referralHubAgreements } from '../fixtures';

export const useGetReferralHubAgreements = [
  http.get('http://localhost/referral-hubs/owned/agreements', () => {
    return HttpResponse.json(referralHubAgreements.get);
  }),
];
