import { application, scenarios } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const usePaginatedScenarios = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/commercial-scenarios`, () => {
    return HttpResponse.json(scenarios.get);
  }),
];
