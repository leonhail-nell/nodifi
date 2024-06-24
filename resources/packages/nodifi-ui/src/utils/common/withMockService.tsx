import type { StoryContext } from '@storybook/react';
import { HttpResponse, RequestHandler, http } from 'msw';
import { FC } from 'react';
import { UserDataFactory } from '../Factories';
import * as MockService from '../Services/mock.service';

export const withMockService = (Story: FC, context: StoryContext): JSX.Element => {
  if (context.parameters?.disableMocks && context.parameters.allowDisableMocks) {
    return <Story />;
  }

  MockService.startMockService();
  MockService.resetHandlers();

  const mocks = (context.parameters?.mocks || []) as RequestHandler[] | [];

  MockService.mockEndpoint([
    http.get(`/users/current-user`, () => HttpResponse.json(UserDataFactory.testAdmin().toolsAccess().create())),
    ...mocks,
  ]);

  return <Story />;
};
