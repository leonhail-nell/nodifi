import { HttpResponse, http } from 'msw';
import { addresses, application, person } from '../fixtures';

export const useCopyableAddressHistories = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/people/${person.initial.id}/copyable-address-histories`,
    () => {
      return HttpResponse.json(addresses.initial);
    }
  ),
];
