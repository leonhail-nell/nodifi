import { HttpResponse, http } from 'msw';
import { application, lenderFlow } from '../fixtures';

export const useGetLenderFlow = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/lender-flow`, () => {
    return HttpResponse.json(lenderFlow.get);
  }),
];
