import { referralStatistics } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useGetReferralStatistics = [
  http.get('http://localhost/partner-portal/referrals/total', () => HttpResponse.json(referralStatistics.initial)),
];
