import { HttpResponse, http } from 'msw';
import { application, structure } from '../fixtures';

export const useAddSpv = [
  http.post(`http://localhost/applications/${application.get.guid}/forms/role-tree/spv`, () => {
    return HttpResponse.json(structure.get.spv);
  }),
];
