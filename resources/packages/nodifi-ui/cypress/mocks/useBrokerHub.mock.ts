import { brokerHub } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useBrokerHub = [
  http.get(`http://localhost/lender-resources/broker-bible`, () => HttpResponse.json({ data: brokerHub.get })),
];
