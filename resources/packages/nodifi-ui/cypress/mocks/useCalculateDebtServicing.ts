import { calculateDebtServicing } from '@cy/fixtures/commercialScenarios';
import { http, HttpResponse } from 'msw';

export const useCalculateDebtServicing = [
  http.post(
    `http://localhost/applications/:application/forms/commercial-scenarios/:scenario/calculate-debt-servicing`,
    () => HttpResponse.json(calculateDebtServicing.post)
  ),
];
