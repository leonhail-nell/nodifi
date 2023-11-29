import { HttpMethod } from '@/utils';
import { HttpResponse, http } from 'msw';
import { setupWorker } from 'msw/browser';

const worker = setupWorker();

let isStarted = false;

export const startMockService = () => {
  if (!isStarted) {
    worker.start();
    isStarted = true;
  }
};

export const mockEndpoint = (method: HttpMethod, endpoint: string, response: object | null) => {
  const handler = http[method](endpoint, () => {
    return HttpResponse.json(response);
  });

  worker.use(handler);
};

export const resetHandlers = () => {
  worker.resetHandlers();
};
