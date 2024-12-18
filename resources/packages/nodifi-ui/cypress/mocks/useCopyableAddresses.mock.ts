import { addresses, application, person } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useCopyableAddresses = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/people/${person.get.id}/copyable-addresses`,
    () => {
      return HttpResponse.json(addresses.initial);
    }
  ),
];
