import { HttpResponse, http } from 'msw';
import { application, assetsAndLiabilities } from '../fixtures';

export const useGetUnmappedLiabilities = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/assets-liabilities/liabilities/unmapped`,
    () => {
      return HttpResponse.json(assetsAndLiabilities.liabilities.initial);
    }
  ),
];
