import { http, HttpResponse } from 'msw';
import { referralHubAgreement } from '../fixtures';

export const useTerminateAgreement = [
  http.put('http://localhost/referral-hubs/owned/agreements/:id', () => {
    return HttpResponse.json(referralHubAgreement.get.terminatedAgreement);
  }),
];
