import { application } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useSubmitCoPilotApplication = [
  http.post(`http://localhost/applications/${application.get.guid}/enablement/submit-copilot`, () => {
    return HttpResponse.json(application.get);
  }),
];
