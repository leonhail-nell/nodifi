import { application, preferencesAndPriorities } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const usePreferencesAndPriorities = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/preferences-and-priorities`, () => {
    return HttpResponse.json(preferencesAndPriorities.get);
  }),
  http.patch(
    `http://localhost/applications/${application.get.guid}/forms/preferences-and-priorities`,
    async ({ request }) => {
      const response = (await request.json()) as object;

      return HttpResponse.json({ ...preferencesAndPriorities.patch, ...response });
    }
  ),
];
