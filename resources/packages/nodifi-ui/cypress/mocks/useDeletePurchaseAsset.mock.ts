
import { application, securities } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useDeletePurchaseAsset = [
  http.delete(
    `http://localhost/applications/${application.get.guid}/enablement/securities/${securities.asset.get.id}`,
    () => {
      return HttpResponse.json();
    }
  ),
];
