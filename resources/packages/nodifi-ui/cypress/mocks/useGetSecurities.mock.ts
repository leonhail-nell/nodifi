import { application, securities } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetSecurities = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
    return HttpResponse.json(securities.empty);
  }),
];
