import { referralHub } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useGetOwnedReferralHub = [
  http.get('http://localhost/referral-hubs/owned', () => {
    return HttpResponse.json(referralHub.get);
  }),
];
