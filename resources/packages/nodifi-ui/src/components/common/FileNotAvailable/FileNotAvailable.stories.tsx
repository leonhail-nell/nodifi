import { FileNotAvailable } from '@/components';
import { Stack } from '@mui/material';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Common/FileNotAvailable',
  component: FileNotAvailable,
  tags: ['autodocs'],
  parameters: {
    layout: 'fullHeight',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=14852-3335&t=R1XXBW0mV9CjaaUt-0',
    },
  },
  decorators: [
    (Story: StoryFn) => {
      return (
        <Stack height={'100%'}>
          <Story />
        </Stack>
      );
    },
  ],
} satisfies Meta<typeof FileNotAvailable>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};
