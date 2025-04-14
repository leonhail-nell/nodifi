import { HttpResponse, http } from 'msw';
import { application } from '../fixtures';

export const useSubmitCoPilotApplication = [
  http.post(`http://localhost/applications/${application.get.guid}/enablement/submit-copilot`, () => {
    return HttpResponse.json(application.get);
  }),
];
