import type { Meta, StoryObj } from '@storybook/react';
import { PurchasePrice } from './PurchasePrice';

const meta = {
  title: 'Components/Blocks/Securities/Purchase Price',
  component: PurchasePrice,
  decorators: [],
  tags: ['autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=1816%3A189318',
    },
  },
} satisfies Meta<typeof PurchasePrice>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {};
