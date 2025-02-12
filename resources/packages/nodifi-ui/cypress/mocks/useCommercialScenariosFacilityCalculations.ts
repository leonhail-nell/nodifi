import { calculateRepayments } from '@cy/fixtures/commercialScenarios';
import { http, HttpResponse } from 'msw';

export const useCommercialScenariosFacilityCalculatiuons = [
  http.post(
    `http://localhost/applications/:application/forms/commercial-scenarios/:scenario/commercial-scenario-entities/:entity/facilities/calculate-repayments`,
    () => HttpResponse.json(calculateRepayments.post)
  ),
];
