import { http, HttpResponse } from 'msw';
import { quotes } from '../fixtures';

export const useGetQuoteTemplates = [
  http.get('http://localhost/quotes', ({ request }) => {
    const url = new URL(request.url);

    if (url.searchParams.get('template') === '1') {
      return HttpResponse.json(quotes.get.template);
    }

    if (url.searchParams.get('page') === '1') {
      return HttpResponse.json(quotes.get.pages.at(0));
    }

    return HttpResponse.json(quotes.get.pages.at(1));
  }),
  http.get('http://localhost/quotes/:id', () => {
    return HttpResponse.json(quotes.get.quote);
  }),
  http.post('http://localhost/quotes/85/generate-pdf', () => {
    return HttpResponse.json(quotes.post.generatePdf);
  }),
  http.post('http://localhost/quotes/run', () => {
    return HttpResponse.json(quotes.post.run);
  }),
];
