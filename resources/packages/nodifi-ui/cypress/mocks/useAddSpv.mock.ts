import { application, structure } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useAddSpv = [
  http.post(`http://localhost/applications/${application.get.guid}/forms/role-tree/spv`, () => {
    return HttpResponse.json(structure.get.spv);
  }),
];
