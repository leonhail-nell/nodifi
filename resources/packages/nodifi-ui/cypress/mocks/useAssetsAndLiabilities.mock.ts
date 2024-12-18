import { application, assetsAndLiabilities } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useAssetsAndLiabilities = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/assets-liabilities`, () => {
    return HttpResponse.json(assetsAndLiabilities.get);
  }),
];
