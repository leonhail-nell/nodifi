import { http, HttpResponse } from 'msw';
import { referralHubs } from '../fixtures';

export const useGetReferralHubs = [
  http.get('http://localhost/referral-hubs', () => HttpResponse.json(referralHubs.initial)),
];
