import { application, cpdd } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetCpddDetails = [
  http.get(
      `http://localhost/applications/${application.get.guid}/enablement/cpdd`,
      () => {
        return HttpResponse.json(cpdd.get);
      }
    )
];
