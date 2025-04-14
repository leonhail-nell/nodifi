import { HttpResponse, http } from 'msw';
import { application, securities } from '../fixtures';

export const useGetPurchaseAsset = [
  http.get(
    `http://localhost/applications/${application.get.guid}/enablement/securities/${securities.asset.get.id}`,
    () => {
      return HttpResponse.json(securities.asset.get);
    }
  ),
];
