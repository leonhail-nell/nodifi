import { HttpResponse, http } from 'msw';
import { application, cpdd } from '../fixtures';

export const useGetCpddDetails = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/cpdd`, () => {
    return HttpResponse.json(cpdd.get);
  }),
];
