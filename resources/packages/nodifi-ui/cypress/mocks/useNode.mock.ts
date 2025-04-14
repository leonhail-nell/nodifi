import { HttpResponse, http } from 'msw';
import { application, node } from '../fixtures';

export const useNode = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree/${node.get.id}`, () => {
    return HttpResponse.json(node.get);
  }),
];
