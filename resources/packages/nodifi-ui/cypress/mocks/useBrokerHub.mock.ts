import { HttpResponse, http } from 'msw';
import { brokerHub } from '../fixtures';

export const useBrokerHub = [
  http.get(`http://localhost/lender-resources/broker-bible`, () => HttpResponse.json({ data: brokerHub.get })),
];
