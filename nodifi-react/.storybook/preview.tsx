import { Container } from '@mui/material';
import type { Args, Preview, StoryFn } from '@storybook/react';
import React from 'react';
import { withBaseProviders, withMockService } from '../src/utils';

// augment the global import.meta type
declare global {
  interface ImportMeta {
    readonly env: {
      PROD: boolean;
    };
  }
}

const preview: Preview = {
  parameters: {
    actions: { argTypesRegex: '^on[A-Z].*' },
    controls: {
      expended: true,
      matchers: {
        color: /(background|color)$/i,
        date: /Date$/,
      },
    },
  },
  decorators: [
    (Story: StoryFn) => (
      <Container maxWidth="lg">
        <Story />
      </Container>
    ),
    (Story: StoryFn, args: Args) =>
      withBaseProviders(Story, {
        baseUrl: getBaseUrl(),
        token: '',
      })(args) as React.ReactElement,
    withMockService,
  ],
};

const getBaseUrl = () => {
  if (!import.meta.env.PROD) {
    return '';
  }

  return `${window.location.origin + '/storybook'}`;
};

export default preview;
