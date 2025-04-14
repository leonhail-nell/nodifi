import { HttpResponse, http } from 'msw';
import { theme } from '../fixtures';

export const useGetTheme = [
  http.get(`http://localhost/account-settings/theme`, () => {
    return HttpResponse.json(theme.get);
  }),
];
