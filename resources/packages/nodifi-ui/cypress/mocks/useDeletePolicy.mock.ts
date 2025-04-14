import { HttpResponse, http } from 'msw';
import { application, securities } from '../fixtures';

export const useDeletePolicy = [
  http.delete(
    `http://localhost/applications/${application.get.guid}/enablement/securities/${securities.policy.get.id}`,
    () => {
      return HttpResponse.json();
    }
  ),
];
