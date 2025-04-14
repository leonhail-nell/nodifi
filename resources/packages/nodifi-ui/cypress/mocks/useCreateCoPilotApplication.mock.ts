import { http, HttpResponse } from 'msw';
import { referral } from '../fixtures';

export const useCreateCoPilotApplication = [
  http.post('http://localhost/partner-portal/referrals/co-pilot', () => {
    return HttpResponse.json(referral.get.coPilot);
  }),
];
