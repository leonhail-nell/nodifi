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
        children: [
          {
            id: '2-1',
            label: 'Boat Moored',
            value: {
              id: '2-1',
            },
          },
          {
            id: '2-2',
            label: 'Jetski',
            value: {
              id: '2-2',
            },
          },
        ],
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
        children: [
          {
            id: '4-1',
            label: 'Bus',
            value: {
              id: '4-1',
            },
          },
          {
            id: '4-2',
            label: 'Prime Mover',
            value: {
              id: '4-2',
            },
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

export const Search: Story = {
  args: {
    ...Default.args,
    search: true,
  },
};
