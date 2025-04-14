import { HttpResponse, http } from 'msw';
import { application, assetsAndLiabilities } from '../fixtures';

export const useAssetsAndLiabilities = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities`, () => {
    return HttpResponse.json(assetsAndLiabilities.get);
  }),
];
