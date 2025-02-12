import { availableBusinesses } from '@cy/fixtures/commercialScenarios';
import { http, HttpResponse } from 'msw';

export const useCommercialScenariosAvailableBusinesses = [
  http.get(`http://localhost/applications/:application/forms/commercial-scenarios/:scenario/available-businesses`, () =>
    HttpResponse.json(availableBusinesses.get)
  ),
];
