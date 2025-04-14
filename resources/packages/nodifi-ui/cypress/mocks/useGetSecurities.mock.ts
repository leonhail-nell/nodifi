import { HttpResponse, http } from 'msw';
import { application, securities } from '../fixtures';

export const useGetSecurities = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
    return HttpResponse.json(securities.empty);
  }),
];
