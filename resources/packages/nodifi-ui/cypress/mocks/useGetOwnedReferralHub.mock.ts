import { http, HttpResponse } from 'msw';
import { referralHub } from '../fixtures';

export const useGetOwnedReferralHub = [
  http.get('http://localhost/referral-hubs/owned', () => {
    return HttpResponse.json(referralHub.get);
  }),
];
