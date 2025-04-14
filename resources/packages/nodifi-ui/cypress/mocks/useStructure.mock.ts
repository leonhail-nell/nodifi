import { HttpResponse, http } from 'msw';
import { application, structure } from '../fixtures';

export const useStructure = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/role-tree/${structure.get.partnership.id}`,
    () => {
      return HttpResponse.json(structure.get.partnership);
    }
  ),
];
