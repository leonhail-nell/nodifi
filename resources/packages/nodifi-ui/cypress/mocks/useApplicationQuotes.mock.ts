import { application } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useApplicationQuotes = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/quotes`, () => {
    return HttpResponse.json([]);
  }),
];
