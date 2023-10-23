import type { StoryContext } from '@storybook/react';
import { FC } from 'react';
import { ThemeProvider } from '../../themes';

export const withNodifiTheme: (Story: FC, context: StoryContext) => JSX.Element = (Story) => (
  <ThemeProvider>
    <Story />
  </ThemeProvider>
);
