import { commercialScenario, commercialScenarios } from '@cy/fixtures/commercialScenarios';
import { HttpResponse, http } from 'msw';

export const useCommercialScenarios = [
  http.get(`http://localhost/applications/:application/forms/commercial-scenarios`, () =>
    HttpResponse.json(commercialScenarios.get)
  ),
  http.post(`http://localhost/applications/:application/forms/commercial-scenarios`, () =>
    HttpResponse.json(commercialScenario.get)
  ),
  http.get(`http://localhost/applications/:application/forms/commercial-scenarios/:scenario`, () =>
    HttpResponse.json(commercialScenario.get)
  ),
  http.patch(`http://localhost/applications/:application/forms/commercial-scenarios/:scenario`, () =>
    HttpResponse.json(commercialScenario.get)
  ),
  http.delete(`http://localhost/applications/:application/forms/commercial-scenarios/:scenario`, () =>
    HttpResponse.json({ status: 204 })
  ),
  http.post(`http://localhost/applications/:application/forms/commercial-scenarios/:scenario/duplicate`, () =>
    HttpResponse.json(commercialScenario.get)
  ),
];
