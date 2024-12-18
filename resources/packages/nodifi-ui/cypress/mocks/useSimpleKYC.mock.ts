import { simpleKYC } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useSimpleKYC = [
  http.get('http://localhost/kyc?filter[per_page]=20', () => {
    return HttpResponse.json(simpleKYC.get.initial);
  }),
  http.get('http://localhost/kyc/1C5vU1AdKfXh4BJxkraJ9J', () => {
    return HttpResponse.json(simpleKYC.get.single);
  }),
  http.post('http://localhost/kyc/search', () => {
    return HttpResponse.json(simpleKYC.post.search);
  }),
  http.post('http://localhost/kyc/1ByrcUPpkpFvSsXTwY8jh3/applications', () => {
    return HttpResponse.json(simpleKYC.post.generateFromData);
  }),
  http.post('http://localhost/kyc', () => {
    return HttpResponse.json(simpleKYC.post.generate);
  }),
];
