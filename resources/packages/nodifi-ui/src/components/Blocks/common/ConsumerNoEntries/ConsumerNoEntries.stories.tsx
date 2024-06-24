import { ConsumerNoEntries } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Blocks/Common/Consumer No Entries',
  component: ConsumerNoEntries,
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=1799%3A173520&mode=dev',
    },
  },
  decorators: [],
  tags: ['autodocs', 'cards'],
} satisfies Meta<typeof ConsumerNoEntries>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    title: 'Headline',
    description: 'Description...',
    buttonLabel: 'Expenses',
  },
};
