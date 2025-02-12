import { availableSecuritiesOwners } from '@cy/fixtures/commercialScenarios';
import { http, HttpResponse } from 'msw';

export const useCommercialScenariosAvailableSecuritiesOwners = [
  http.get(
    `http://localhost/applications/:application/forms/commercial-scenarios/:scenario/available-securities-owners`,
    () => HttpResponse.json(availableSecuritiesOwners.get)
  ),
];
