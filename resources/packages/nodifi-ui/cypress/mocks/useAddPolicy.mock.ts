import { HttpResponse, http } from 'msw';
import { application, securities } from '../fixtures';

export const useAddPolicy = [
  http.post(`http://localhost/applications/${application.get.guid}/enablement/policies`, () => {
    return HttpResponse.json(securities.policy.get);
  }),
];
