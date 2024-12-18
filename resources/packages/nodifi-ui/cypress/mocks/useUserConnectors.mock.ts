import { connectors } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useUserConnectors = [
  http.get(`http://localhost/connectors?users[]=3`, () => {
    return HttpResponse.json(connectors.get);
  }),
];
