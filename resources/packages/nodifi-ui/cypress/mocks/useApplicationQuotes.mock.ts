import { HttpResponse, http } from 'msw';
import { application } from '../fixtures';

export const useApplicationQuotes = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/quotes`, () => {
    return HttpResponse.json([]);
  }),
];
