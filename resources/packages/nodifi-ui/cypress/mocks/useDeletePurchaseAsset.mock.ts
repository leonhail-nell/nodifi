import { HttpResponse, http } from 'msw';
import { application, securities } from '../fixtures';

export const useDeletePurchaseAsset = [
  http.delete(
    `http://localhost/applications/${application.get.guid}/enablement/securities/${securities.asset.get.id}`,
    () => {
      return HttpResponse.json();
    }
  ),
];
