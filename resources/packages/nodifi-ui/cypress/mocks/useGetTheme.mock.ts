import { theme } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetTheme = [
  http.get(`http://localhost/account-settings/theme`, () => {
    return HttpResponse.json(theme.get);
  }),
];
