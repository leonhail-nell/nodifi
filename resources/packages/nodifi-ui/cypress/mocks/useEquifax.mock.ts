import { HttpResponse, http } from 'msw';
import { equifax } from '../fixtures';

export const useEquifax = [
  http.get('http://localhost/equifax/group/check', () => {
    return HttpResponse.json({ enabled: false });
  }),
  http.patch('http://localhost/equifax/group/enable', () => {
    return HttpResponse.json({ enabled: true });
  }),
  http.patch('http://localhost/equifax/group/disable', () => {
    return HttpResponse.json({ enabled: false });
  }),
  http.get('http://localhost/equifax', () => {
    return HttpResponse.json(equifax.get.reports);
  }),
  http.get('http://localhost/equifax/products', () => {
    return HttpResponse.json(equifax.get.products);
  }),
  http.post('http://localhost/equifax/ppsr', () => {
    return HttpResponse.json(equifax.get.ppsr);
  }),
  http.get('http://localhost/equifax/924826598103683072', () => {
    return HttpResponse.json(equifax.get.ppsr);
  }),
  http.post('http://localhost/equifax/company-file-current', async ({ request }) => {
    const payload = (await request.json()) as { acn?: string };

    switch (payload?.acn) {
      case '007249989':
        return HttpResponse.json(equifax.get.companyFilePending);
      case '004499987':
        return HttpResponse.json(equifax.get.companyFileError);
      default:
        return HttpResponse.json(equifax.get.companyFileSuccess);
    }
  }),
  http.get('http://localhost/equifax/000425865', () => {
    return HttpResponse.json(equifax.get.companyFileSuccess);
  }),
  http.get('http://localhost/equifax/007249989', () => {
    return HttpResponse.json(equifax.get.companyFilePending);
  }),
  http.get('http://localhost/equifax/004499987', () => {
    return HttpResponse.json(equifax.get.companyFileError);
  }),
  http.get('http://localhost/equifax/summary', () => {
    return HttpResponse.json(equifax.get.summary);
  }),
];
