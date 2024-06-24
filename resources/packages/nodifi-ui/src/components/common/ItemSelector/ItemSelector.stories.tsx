import type { Meta, StoryObj } from '@storybook/react';
import { ItemSelector } from './ItemSelector.component';

const meta = {
  title: 'Components/Common/Item Selector',
  component: ItemSelector,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
  argTypes: { onClick: { action: 'clicked' } },
  tags: ['autodocs', 'selector', 'listItem'],
} satisfies Meta<typeof ItemSelector>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=4466-93509&mode=dev',
    },
  },
  args: {
    items: [
      {
        id: '1',
        label: 'Motor Vehicle',
        value: {
          id: '1',
        },
      },
      {
        id: '2',
        label: 'Leisure Goods',
        value: {
          id: '2',
        },
      },
      {
        id: '3',
        label: 'Agricultural Machinery',
        value: {
          id: '3',
        },
      },
      {
        id: '4',
        label: 'Heavy Vehicles',
        value: {
          id: '4',
        },
      },
    ],
  },
};
