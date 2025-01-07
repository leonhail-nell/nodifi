import { application, servicing } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetServicingDetails = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/servicing-details`, () => {
    return HttpResponse.json(servicing.get);
  }),
];
