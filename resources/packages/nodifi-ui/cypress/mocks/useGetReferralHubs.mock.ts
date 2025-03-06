import { referralHubs } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useGetReferralHubs = [
  http.get('http://localhost/referral-hubs', () => HttpResponse.json(referralHubs.initial)),
];
