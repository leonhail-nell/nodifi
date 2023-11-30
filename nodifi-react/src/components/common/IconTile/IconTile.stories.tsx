import { Person } from '@mui/icons-material';
import type { Meta, StoryObj } from '@storybook/react';
import { IconTile } from '.';

const meta = {
  title: 'Components/Common/Icon Tile',
  component: IconTile,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
  tags: ['cards'],
} satisfies Meta<typeof IconTile>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    icon: Person,
  },
};
