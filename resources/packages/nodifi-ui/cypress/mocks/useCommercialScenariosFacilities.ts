import { facility } from '@cy/fixtures/commercialScenarios';
import { http, HttpResponse } from 'msw';

export const useCommercialScenariosFacilites = [
  http.get(
    `http://localhost/applications/:application/forms/commercial-scenarios/:scenario/commercial-scenario-entities/:entity/facilities/:facility`,
    () => HttpResponse.json(facility.get.newAndExisting)
  ),
  http.patch(
    `http://localhost/applications/:application/forms/commercial-scenarios/:scenario/commercial-scenario-entities/:entity/facilities/:facility`,
    () => HttpResponse.json(facility.get.newAndExisting)
  ),
  http.delete(
    `http://localhost/applications/:application/forms/commercial-scenarios/:scenario/commercial-scenario-entities/:entity/facilities/:facility`,
    () => HttpResponse.json({ status: 204 })
  ),
];
