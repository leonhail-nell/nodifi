import { RequestHandler } from 'msw';
import { setupWorker } from 'msw/browser';

const worker = setupWorker();

let isStarted = false;

export const startMockService = async () => {
  if (!isStarted) {
    await worker.start();
    isStarted = true;
  }
};

export const mockEndpoint = (handlers: RequestHandler[]) => {
  worker.use(...handlers);
};

export const resetHandlers = () => {
  worker.resetHandlers();
};
