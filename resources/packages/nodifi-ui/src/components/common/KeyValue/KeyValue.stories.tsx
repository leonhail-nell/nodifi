import { KeyValue } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Common/Key Value',
  component: KeyValue,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
  tags: ['common'],
} satisfies Meta<typeof KeyValue>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    keyText: 'This is the key',
    valueText: 'This is the value',
  },
};
