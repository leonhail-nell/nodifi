import { application, submitApiStatus } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useSubmitApiStatus = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/submit-api-status`, () => {
    return HttpResponse.json(submitApiStatus.get.enabled);
  }),
];
