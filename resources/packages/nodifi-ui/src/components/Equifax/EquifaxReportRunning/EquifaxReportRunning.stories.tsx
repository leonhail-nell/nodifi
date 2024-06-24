import { EquifaxThemeProvider } from '@/themes';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { EquifaxReportRunning } from './EquifaxReportRunning.component';

const meta = {
  title: 'Equifax/Blocks/Equifax Report Running',
  tags: ['autodocs', 'blocks'],
  component: EquifaxReportRunning,

  decorators: [
    (Story: StoryFn) => {
      return (
        <EquifaxThemeProvider>
          <Story />
        </EquifaxThemeProvider>
      );
    },
  ],
  parameters: {
    layout: 'fullHeight',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=13994-9752&mode=design',
    },
  },
} satisfies Meta<typeof EquifaxReportRunning>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    title: 'Retrieving Equifax Apply Report for Max Legroom',
  },
};
