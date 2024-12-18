import { accessibleUsers } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useAccessibleUsers = [
  http.get(`http://localhost/users/accessible-users`, () => {
    return HttpResponse.json(accessibleUsers.get);
  }),
];
