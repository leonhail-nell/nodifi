import { HttpResponse, http } from 'msw';
import { application, scenarios } from '../fixtures';

export const usePaginatedScenarios = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/commercial-scenarios`, () => {
    return HttpResponse.json(scenarios.get);
  }),
];
