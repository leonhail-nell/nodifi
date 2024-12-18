import { applicants, application, preferencesAndPriorities } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useApplicants = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/people/applicants`, () => {
    return HttpResponse.json(applicants.get);
  }),
  http.patch(`http://localhost/applications/${application.get.guid}/forms/preferences-and-priorities`, () => {
    return HttpResponse.json(preferencesAndPriorities.patch);
  }),
];
