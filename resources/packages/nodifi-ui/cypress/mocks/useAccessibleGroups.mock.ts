import { HttpResponse, http } from 'msw';
import { accessibleGroups } from '../fixtures';

export const useAccessibleGroups = [
  http.get(`http://localhost/users/accessible-groups`, () => {
    return HttpResponse.json(accessibleGroups.get);
  }),
];
