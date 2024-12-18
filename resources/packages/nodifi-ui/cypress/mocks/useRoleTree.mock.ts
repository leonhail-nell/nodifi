import { application, roleTree } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useRoleTree = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
    return HttpResponse.json(roleTree.get);
  }),
];
