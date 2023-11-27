import { defaultFilter } from '@/constants';
import { withNodifiTheme } from '@/utils/common/withNodifiTheme';
import type { Meta, StoryObj } from '@storybook/react';
import { ActiveFilter } from './ActiveFilter.component';

const meta = {
  title: 'Components/Buttons/Active Filter',
  component: ActiveFilter,
  parameters: {
    layout: 'centered',
  },
  decorators: [withNodifiTheme],
  tags: ['autodocs', 'buttons'],
} satisfies Meta<typeof ActiveFilter>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    data: defaultFilter,
  },
};
