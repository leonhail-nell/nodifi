import { StoryContext } from '@storybook/react';
import axios from 'axios';
import { trim } from 'lodash';

/**
 * Connects to a real backend on component load if mocks are disabled. If not,
 * we fall through to the api mocking service.
 */
export const mocksLoader = async (context: StoryContext) => {
  context.parameters.allowDisableMocks = getAllowDisableMocks();
  if (!context.parameters.allowDisableMocks || !context.parameters?.disableMocks) {
    if (context.parameters?.disableMocks) {
      console.warn(
        'The mock service worker has been disabled, however mocking is required in this environment. Please ensure there are mocked responses to fall back to.'
      );
    }

    return;
  }

  const clientId = validateEnvironment('STORYBOOK_API_CLIENT_ID');
  const clientSecret = validateEnvironment('STORYBOOK_API_CLIENT_SECRET');
  const username = validateEnvironment('STORYBOOK_API_USERNAME');
  const password = validateEnvironment('STORYBOOK_API_PASSWORD');

  context.parameters.baseUrl = trim(validateEnvironment('STORYBOOK_API_BASE_URL'), '/');
  context.parameters.token =
    (
      await axios.post(context.parameters.baseUrl + '/oauth/token', {
        client_id: clientId,
        client_secret: clientSecret,
        grant_type: 'password',
        username,
        password,
      })
    ).data?.access_token ?? '';
};

const validateEnvironment = (variable: string): string => {
  if (import.meta.env[variable] === undefined || import.meta.env[variable] === '') {
    const message = `The ${variable} environment variable must be set when \`disableMocks\` is enabled.`;
    console.error(`${message} Read more: https://storybook.js.org/docs/configure/environment-variables`);
    throw Error(message);
  }

  return import.meta.env[variable];
};

const getAllowDisableMocks = (): boolean => {
  return (import.meta.env.STORYBOOK_ALLOW_DISABLE_MOCKS ?? 'false') === 'true';
};
