import { HttpResponse, http } from 'msw';
import { referral } from '../fixtures';

export const useGetReferral = [
  http.get('http://localhost/partner-portal/referrals/:id', () => HttpResponse.json(referral.get.coPilot)),
];
