import { HttpResponse, http } from 'msw';
import { application, servicing } from '../fixtures';

export const useGetServicingDetails = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/servicing-details`, () => {
    return HttpResponse.json(servicing.get);
  }),
];
