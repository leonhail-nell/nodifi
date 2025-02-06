import { application, businesses } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetBusinessesAttached = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree/businesses/attached`, () => {
    return HttpResponse.json(businesses.get);
  }),
];
