import { application, creditPaper, groupUsers } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useCreditPaperGroupUsers = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/credit-papers/${creditPaper.get.id}/group-users`, () => {
    return HttpResponse.json(groupUsers.get);
  }),
];
