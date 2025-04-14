import { HttpResponse, http } from 'msw';
import { application, securities } from '../fixtures';

export const useUpdatePurchaseAsset = [
  http.patch(
    `http://localhost/applications/${application.get.guid}/enablement/securities/${securities.asset.get.id}`,
    () => {
      return HttpResponse.json(securities.asset.get);
    }
  ),
];
