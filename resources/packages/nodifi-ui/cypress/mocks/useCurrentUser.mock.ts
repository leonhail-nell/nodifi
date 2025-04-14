import { http, HttpResponse } from 'msw';
import { currentUser } from '../fixtures';

export const useCurrentUser = [
  http.get('http://localhost/users/current-user', () => HttpResponse.json(currentUser.initial)),
];
