import * as MockService from '@/utils';
import { HttpMethod } from '@/utils';
import type { StoryContext } from '@storybook/react';
import { FC } from 'react';

interface MockParameter {
  method: HttpMethod;
  endpoint: string;
  response: object | null;
}

export const withMockService = (Story: FC, context: StoryContext): JSX.Element => {
  MockService.startMockService();

  MockService.resetHandlers();

  MockService.mockEndpoint('get', '/users/current-user', null);

  const mocks = context.parameters?.mocks as MockParameter[] | undefined;

  if (mocks) {
    mocks.forEach(({ method, endpoint, response }) => {
      MockService.mockEndpoint(method, endpoint, response);
    });
  }

  return <Story />;
};
