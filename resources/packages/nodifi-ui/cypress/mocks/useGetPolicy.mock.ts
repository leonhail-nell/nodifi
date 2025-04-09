import { application, securities } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetPolicy = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/policies/${securities.policy.get.id}`, () => {
     return HttpResponse.json(securities.policy.get);
   }),
];
