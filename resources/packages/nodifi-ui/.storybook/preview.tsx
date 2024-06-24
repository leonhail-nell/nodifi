import type { Preview, StoryContext, StoryFn } from '@storybook/react';
import { BaseProvider } from '../src/providers';
import { withMockService } from '../src/utils/common/withMockService';
import { mocksLoader } from '../src/utils/common/mocksLoader';
import { addHeightStyles } from './utils';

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
    options: {
      storySort: {
        order: ['Components', 'Features', 'Application Steps', 'Equifax'],
      },
    },
  },
  loaders: [
    mocksLoader
  ],
  decorators: [
    (Story: StoryFn, context: StoryContext) => {
      addHeightStyles(context);

      return (
        <BaseProvider
          baseUrl={context.parameters.baseUrl ? `${context.parameters.baseUrl}/api/v2/` : '/'}
          token={context.parameters.token ?? ''}
        >
          <Story />
        </BaseProvider>
      );
    },
    withMockService,
  ],
};

export default preview;
