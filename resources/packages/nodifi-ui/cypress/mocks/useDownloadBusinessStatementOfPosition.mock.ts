import { HttpResponse, http } from 'msw';
import { application, business } from '../fixtures';

export const useDownloadBusinessStatementOfPosition = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/assets-liabilities/businesses/${business.initial.id}/download`,
    () => {
      return HttpResponse.json({});
    }
  ),
];
