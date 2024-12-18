import { accessibleGroups } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useAccessibleGroups = [
  http.get(`http://localhost/users/accessible-groups`, () => {
    return HttpResponse.json(accessibleGroups.get);
  }),
];
