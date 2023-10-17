import { withNodifiTheme } from '@/utils/common/withNodifiTheme';
import type { Meta, StoryObj } from '@storybook/react';
import { EmptyCard } from '.';

const meta = {
  title: 'Components/Cards/Empty Card',
  component: EmptyCard,
  parameters: {
    layout: 'centered',
  },
  decorators: [withNodifiTheme],
  tags: ['autodocs', 'cards'],
} satisfies Meta<typeof EmptyCard>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    title: 'Add New Template',
    sx: { padding: 10 },
  },
};
