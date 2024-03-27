import { PageTitle } from '@/components';
import { LenderResultsLogo } from '@/constants';
import { EquifaxThemeProvider } from '@/themes';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';

const meta = {
  title: 'Equifax/Blocks/Equifax Page Header',
  component: PageTitle,
  tags: ['autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      return (
        <EquifaxThemeProvider>
          <Story />
        </EquifaxThemeProvider>
      );
    },
  ],
} satisfies Meta<typeof PageTitle>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    logo: {
      src: LenderResultsLogo.equifax,
      alt: 'Equifax',
    },
  },
};

export const WithButton: Story = {
  args: {
    logo: {
      src: LenderResultsLogo.equifax,
      alt: 'Equifax',
    },
    actions: [
      {
        label: 'Button',
      },
    ],
  },
};
