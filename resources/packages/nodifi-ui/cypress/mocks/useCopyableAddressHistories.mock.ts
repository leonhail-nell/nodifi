import { addresses, application, person } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useCopyableAddressHistories = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/people/${person.get.id}/copyable-address-histories`,
    () => {
      return HttpResponse.json(addresses.initial);
    }
  ),
];
