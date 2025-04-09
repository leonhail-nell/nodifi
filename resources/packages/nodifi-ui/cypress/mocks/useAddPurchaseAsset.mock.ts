import { application, securities } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useAddPurchaseAsset = [
  http.post(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
     return HttpResponse.json(securities.asset.get);
   }),
];
