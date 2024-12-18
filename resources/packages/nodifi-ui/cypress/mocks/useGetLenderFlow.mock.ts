import { application, lenderFlow } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetLenderFlow = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/lender-flow`, () => {
    return HttpResponse.json(lenderFlow.get);
  }),
];
