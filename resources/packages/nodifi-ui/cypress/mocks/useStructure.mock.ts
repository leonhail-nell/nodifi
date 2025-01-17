import { application, structure } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useStructure = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/role-tree/${structure.get.partnership.id}`,
    () => {
      return HttpResponse.json(structure.get.partnership);
    }
  ),
];
