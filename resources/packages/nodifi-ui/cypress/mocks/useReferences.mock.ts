import { application, references } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useReferences = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/references`, () => {
    return HttpResponse.json(references.get);
  }),
  http.get(`http://localhost/applications/${application.get.guid}/forms/references/${references.get[0]?.id}`, () => {
    return HttpResponse.json(references.get[0]);
  }),
  http.post(`http://localhost/applications/${application.get.guid}/forms/references`, () => {
    return HttpResponse.json(references.post);
  }),
  http.patch(`http://localhost/applications/${application.get.guid}/forms/references/${references.get[0]?.id}`, () => {
    return HttpResponse.json(references.patch);
  }),
  http.delete(`http://localhost/applications/${application.get.guid}/forms/references/${references.get[0]?.id}`, () => {
    return HttpResponse.json(references.delete);
  }),
];
