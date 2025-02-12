import { security } from '@cy/fixtures/commercialScenarios';
import { http, HttpResponse } from 'msw';

export const useCommercialScenariosSecurities = [
  http.post(`http://localhost/applications/:application/forms/commercial-scenarios/:scenario/securities`, () =>
    HttpResponse.json(security.get)
  ),
  http.patch(
    `http://localhost/applications/:application/forms/commercial-scenarios/:scenario/securities/:security`,
    () => HttpResponse.json(security.get)
  ),
  http.delete(
    `http://localhost/applications/:application/forms/commercial-scenarios/:scenario/securities/:security`,
    () => HttpResponse.json({ status: 204 })
  ),
];
