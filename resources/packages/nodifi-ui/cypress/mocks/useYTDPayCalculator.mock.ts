import { http, HttpResponse } from 'msw';
import { ytdCalculator } from '../fixtures';

export const useYTDPayCalculator = [
  http.post('http://localhost/calculators/ytd-wage', () => {
    return HttpResponse.json(ytdCalculator.post);
  }),
];
