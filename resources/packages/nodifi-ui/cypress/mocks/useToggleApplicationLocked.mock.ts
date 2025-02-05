import { application } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useToggleApplicationLocked = [
  http.patch(`http://localhost/applications/${application.get.guid}/enablement/toggle-application-locked`, () => {
    return HttpResponse.json(application.get);
  }),
];
