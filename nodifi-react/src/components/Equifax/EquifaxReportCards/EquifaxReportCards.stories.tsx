import { EquifaxReportCards } from '@/components';
import { EquifaxThemeProvider } from '@/themes';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';

const meta = {
  title: 'Equifax/Equifax Report Cards',
  component: EquifaxReportCards,
  parameters: {
    layout: 'centered',
  },
  tags: ['autodocs', 'cards'],
  decorators: [
    (Story: StoryFn) => {
      return (
        <EquifaxThemeProvider>
          <Story />
        </EquifaxThemeProvider>
      );
    },
  ],
} satisfies Meta;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    canUseEquifax: true,
  },
};
