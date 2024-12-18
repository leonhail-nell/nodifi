import { application, node } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useNode = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree/${node.get.id}`, () => {
    return HttpResponse.json(node.get);
  }),
];
