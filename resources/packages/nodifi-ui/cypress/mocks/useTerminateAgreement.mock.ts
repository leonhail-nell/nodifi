import { referralHubAgreement } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useTerminateAgreement = [
  http.put('http://localhost/referral-hubs/owned/agreements/:id', () => {
    return HttpResponse.json(referralHubAgreement.get.terminatedAgreement);
  }),
];
