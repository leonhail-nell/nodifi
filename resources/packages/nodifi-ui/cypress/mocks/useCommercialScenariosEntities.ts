import { entity } from '@cy/fixtures/commercialScenarios';
import { http, HttpResponse } from 'msw';

export const useCommercialScenariosEntities = [
  http.get(
    `http://localhost/applications/:application/forms/commercial-scenarios/:scenario/commercial-scenario-entities/:entity`,
    () => HttpResponse.json(entity.get)
  ),
  http.delete(
    `http://localhost/applications/:application/forms/commercial-scenarios/:scenario/commercial-scenario-entities/:entity`,
    () => HttpResponse.json({ statuc: 204 })
  ),
];
