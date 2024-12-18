import { http, HttpResponse } from 'msw';

export const useAddressAutocomplete = [
  http.get(`http://localhost/address-search/autocomplete`, () => {
    return HttpResponse.json([
      {
        placeId: 'ChIJOx-gJuXJsGoRbr64vxEXF58',
        description: '12 Lightsview Avenue, Lightsview South Australia 5085, Australia',
      },
    ]);
  }),
];
