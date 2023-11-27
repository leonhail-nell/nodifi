import { withNodifiTheme } from '@/utils/common/withNodifiTheme';
import { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { ToggleButtons } from './ToggleButtons.component';

const meta = {
  title: 'Components/Buttons/Toggle Buttons',
  component: ToggleButtons,
  parameters: {
    layout: 'centered',
  },
  argTypes: { onChanged: { action: 'onChanged' } },
  decorators: [(Story, args) => Story(args) as ReactElement, withNodifiTheme],
  tags: ['buttons', 'autodocs'],
} satisfies Meta<typeof ToggleButtons>;

type Story = StoryObj<typeof ToggleButtons>;

export default meta;

export const Default: Story = {
  args: {
    value: 'All',
    label: 'Button Selection',
    items: [
      { id: 'All', value: 'All' },
      { id: 'Active', value: 'Active' },
    ],
  },
};
