import { HttpResponse, http } from 'msw';
import { application, roleTree } from '../fixtures';

export const useRoleTree = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree`, () => {
    return HttpResponse.json(roleTree.get);
  }),
];
