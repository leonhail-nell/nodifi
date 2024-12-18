import { ytdCalculator } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useYTDPayCalculator = [
  http.post('http://localhost/calculators/ytd-wage', () => {
    return HttpResponse.json(ytdCalculator.post);
  }),
];
