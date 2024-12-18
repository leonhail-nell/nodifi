import { faker } from '@faker-js/faker';
import { http, HttpResponse } from 'msw';

export const useGlassGuide = [
  http.get(`http://localhost/glass-guide/years`, () => {
    const currentYear = new Date().getFullYear();

    return HttpResponse.json(Array.from({ length: 10 }, (_, index) => (currentYear - index).toString()));
  }),
  http.get(`http://localhost/glass-guide/manufacturers`, () => {
    return HttpResponse.json(
      Array.from({ length: 30 }, () => ({
        id: faker.string.alpha({ length: 3 }),
        name: faker.string.alpha({ length: 3 }),
      }))
    );
  }),
  http.get(`http://localhost/glass-=guid/models`, () => {
    return HttpResponse.json({});
  }),
  http.get(`http://localhost/glass-guide/auto-detaiils`, () => {
    return HttpResponse.json({});
  }),
  http.get(`http://localhost/glass-guide/variants`, () => {
    return HttpResponse.json({});
  }),
  http.get(`http://localhost/glass-guide/kilimeter-adjustment`, () => {
    return HttpResponse.json({});
  }),
  http.get(`http://localhost/glass-guide/vehicle-specification`, () => {
    return HttpResponse.json({});
  }),
];
