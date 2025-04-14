import { HttpResponse, http } from 'msw';
import { application, creditPaper, groupUsers } from '../fixtures';

export const useCreditPaperGroupUsers = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/credit-papers/${creditPaper.get.id}/group-users`,
    () => {
      return HttpResponse.json(groupUsers.get);
    }
  ),
];
