import { application, businesses } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetRoleTreeBusinesses = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree/businesses`, () => {
    return HttpResponse.json(businesses.get);
  }),
];
