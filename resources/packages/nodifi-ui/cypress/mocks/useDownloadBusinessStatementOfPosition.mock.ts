import { HttpResponse, http } from 'msw';
import { application, business } from '../fixtures';

export const useDownloadBusinessStatementOfPosition = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/assets-liabilities/businesses/${business.get.id}/download`,
    () => {
      return HttpResponse.json({});
    }
  ),
];
