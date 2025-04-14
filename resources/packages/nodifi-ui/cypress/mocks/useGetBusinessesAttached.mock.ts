import { HttpResponse, http } from 'msw';
import { application, businesses } from '../fixtures';

export const useGetBusinessesAttached = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/role-tree/businesses/attached`, () => {
    return HttpResponse.json(businesses.get);
  }),
];
