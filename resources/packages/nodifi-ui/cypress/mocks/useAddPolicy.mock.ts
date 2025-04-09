import { application, securities } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useAddPolicy = [
  http.post(`http://localhost/applications/${application.get.guid}/enablement/policies`, () => {
     return HttpResponse.json(securities.policy.get);
   }),
];
