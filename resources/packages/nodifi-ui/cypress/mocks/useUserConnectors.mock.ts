import { HttpResponse, http } from 'msw';
import { connectors } from '../fixtures';

export const useUserConnectors = [
  http.get(`http://localhost/connectors?users[]=3`, () => {
    return HttpResponse.json(connectors.get);
  }),
];
