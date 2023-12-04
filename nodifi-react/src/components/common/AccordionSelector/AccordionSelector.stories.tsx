import { AccordionSelector } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Accordions/Accordion Selector',
  component: AccordionSelector,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
  argTypes: { onClick: { action: 'clicked' } },
  tags: ['autodocs', 'selector', 'accordion'],
} satisfies Meta<typeof AccordionSelector>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=175%3A90128',
    },
  },
  args: {
    items: [
      {
        id: 1,
        label: 'Motor Vehicle',
      },
      {
        id: 2,
        label: 'Leisure Goods',
        children: [
          {
            id: '2-1',
            label: 'Boat Moored',
          },
          {
            id: '2-2',
            label: 'Jetski',
          },
        ],
      },
      {
        id: 3,
        label: 'Agricultural Machinery',
      },
      {
        id: 4,
        label: 'Heavy Vehicles',
        children: [
          {
            id: '4-1',
            label: 'Bus',
          },
          {
            id: '4-2',
            label: 'Prime Mover',
          },
        ],
      },
    ],
  },
};

export const Collapsed: Story = {
  args: {
    ...Default.args,
    collapsed: true,
  },
};

export const SingleDepth: Story = {
  args: {
    ...Default.args,
    noChildren: true,
  },
};
