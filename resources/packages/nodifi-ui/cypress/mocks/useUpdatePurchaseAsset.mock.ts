import { application, securities } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useUpdatePurchaseAsset = [
  http.patch(`http://localhost/applications/${application.get.guid}/enablement/securities/${securities.asset.get.id}`, () => {
     return HttpResponse.json(securities.asset.get);
   }),
];
