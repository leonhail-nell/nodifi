import { HttpResponse, http } from 'msw';
import { referrals } from '../fixtures';

export const useGetReferrals = [
  http.get('http://localhost/partner-portal/referrals', () => HttpResponse.json(referrals.initial)),
];
