import { ThemeProvider } from '@/themes';
import type { StoryContext } from '@storybook/react';
import { FC } from 'react';

export const withNodifiTheme: (Story: FC, context: StoryContext) => JSX.Element = (Story) => {
  return (
    <ThemeProvider>
      <Story />
    </ThemeProvider>
  );
};
