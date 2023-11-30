import { Steps } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Common/Steps',
  component: Steps,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
  tags: ['common'],
} satisfies Meta<typeof Steps>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    steps: 5,
    index: 2,
  },
};
