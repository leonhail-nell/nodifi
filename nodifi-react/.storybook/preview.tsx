import { Container } from '@mui/material';
import type { Preview, StoryFn } from '@storybook/react';
import { BaseProvider } from '../src/providers';
import { withMockService } from '../src/utils';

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
      <BaseProvider baseUrl={'/'} token={''}>
        <Container maxWidth="lg">
          <Story />
        </Container>
      </BaseProvider>
    ),
    withMockService,
  ],
};

export default preview;
