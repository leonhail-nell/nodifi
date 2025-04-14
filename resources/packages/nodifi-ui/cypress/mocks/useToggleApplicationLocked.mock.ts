import { HttpResponse, http } from 'msw';
import { application } from '../fixtures';

export const useToggleApplicationLocked = [
  http.patch(`http://localhost/applications/${application.get.guid}/enablement/toggle-application-locked`, () => {
    return HttpResponse.json(application.get);
  }),
];
