import { application, business } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useDownloadBusinessStatementOfPosition = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/assets-liabilities/businesses/${business.get.id}/download`,
    () => {
      return HttpResponse.json({});
    }
  ),
];
