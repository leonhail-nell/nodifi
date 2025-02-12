import { availableScorecards } from '@cy/fixtures/commercialScenarios';
import { http, HttpResponse } from 'msw';

export const useCommercialScenariosAvailableScorecards = [
  http.get(`http://localhost/applications/:application/forms/commercial-scenarios/:scenario/available-scorecards`, () =>
    HttpResponse.json(availableScorecards.get)
  ),
];
