import { referral } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetReferral = [
  http.get('http://localhost/partner-portal/referrals/:id', () => HttpResponse.json(referral.get.coPilot)),
];
