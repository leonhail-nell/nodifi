import { application, primaryEntity } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const usePrimaryEntity = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/enquiry/business/*`, () => {
    return HttpResponse.json();
  }),
  http.post(`http://localhost/applications/${application.get.guid}/forms/enquiry/business`, () => {
    return HttpResponse.json(primaryEntity.get);
  }),
  http.patch(
    `http://localhost/applications/${application.get.guid}/forms/enquiry/business/${primaryEntity.get.id}`,
    () => {
      return HttpResponse.json(primaryEntity.get);
    }
  ),
];
