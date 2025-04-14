import { HttpResponse, http } from 'msw';
import { application, securities } from '../fixtures';

export const useAddPurchaseAsset = [
  http.post(`http://localhost/applications/${application.get.guid}/enablement/securities`, () => {
    return HttpResponse.json(securities.asset.get);
  }),
];
