import { HttpResponse, http } from 'msw';
import { standaloneQuotes } from '../fixtures';

export const useGetQuotes = [
  http.get(`http://localhost/standalone-quotes`, () => {
    return HttpResponse.json(standaloneQuotes.get);
  }),
];
