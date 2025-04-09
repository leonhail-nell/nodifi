
import { application, securities } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useDeletePolicy = [
  http.delete(
    `http://localhost/applications/${application.get.guid}/enablement/securities/${securities.policy.get.id}`,
    () => {
      return HttpResponse.json();
    }
  ),
];
