import { currentUser } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useCurrentUser = [
  http.get('http://localhost/users/current-user', () => HttpResponse.json(currentUser.initial)),
];
