import { http, HttpResponse } from 'msw';
import { accessibleUsers } from '../fixtures';

export const useAccessibleUsers = [
  http.get(`http://localhost/users/accessible-users`, () => {
    return HttpResponse.json(accessibleUsers.get);
  }),
];
