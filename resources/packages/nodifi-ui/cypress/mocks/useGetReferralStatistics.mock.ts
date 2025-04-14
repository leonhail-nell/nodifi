import { http, HttpResponse } from 'msw';
import { referralStatistics } from '../fixtures';

export const useGetReferralStatistics = [
  http.get('http://localhost/partner-portal/referrals/total', () => HttpResponse.json(referralStatistics.initial)),
];
