import { HttpResponse, http } from 'msw';
import { application, primaryEntity } from '../fixtures';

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
