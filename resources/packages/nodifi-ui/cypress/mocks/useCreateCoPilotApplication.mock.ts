import { referral } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useCreateCoPilotApplication = [
  http.post('http://localhost/partner-portal/referrals/co-pilot', () => {
    return HttpResponse.json(referral.get.coPilot);
  }),
];
