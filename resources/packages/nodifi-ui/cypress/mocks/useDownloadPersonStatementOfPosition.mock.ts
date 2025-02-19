import { application, person } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useDownloadPersonStatementOfPosition = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/assets-liabilities/people/${person.get.id}/download`,
    () => {
      return HttpResponse.json('mocked response');
    }
  ),
];
