import { application } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useChangeApplicationType = [
  http.patch(`http://localhost/applications/${application.get.guid}/enablement/change-application-type`, () => {
    return HttpResponse.json(undefined, { status: 204 });
  }),
];
