import { HttpResponse, http } from 'msw';
import { application, securities } from '../fixtures';

export const useUpdatePolicy = [
  http.patch(
    `http://localhost/applications/${application.get.guid}/enablement/policies/${securities.policy.get.id}`,
    () => {
      return HttpResponse.json(securities.policy.get);
    }
  ),
];
