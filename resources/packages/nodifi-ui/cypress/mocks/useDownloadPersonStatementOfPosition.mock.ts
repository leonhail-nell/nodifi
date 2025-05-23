import { HttpResponse, http } from 'msw';
import { application, person } from '../fixtures';

export const useDownloadPersonStatementOfPosition = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/assets-liabilities/people/${person.initial.id}/download`,
    () => {
      return HttpResponse.json('mocked response');
    }
  ),
];
