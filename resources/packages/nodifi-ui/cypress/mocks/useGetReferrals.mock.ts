import { referrals } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetReferrals = [
  http.get('http://localhost/partner-portal/referrals', () => HttpResponse.json(referrals.initial)),
];
