import { DeleteForever, Edit, Person } from '@mui/icons-material';
import type { Meta, StoryObj } from '@storybook/react';
import { NavigationCard } from '.';

const meta = {
  title: 'Components/Cards/Navigation Card',
  component: NavigationCard,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
  tags: ['autodocs', 'cards'],
} satisfies Meta<typeof NavigationCard>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    title: 'Card Title',
    description: 'Card description',
    icon: Person,
  },
};

export const WithMenu: Story = {
  args: {
    ...Default.args,
    actions: [
      {
        icon: Edit,
        title: 'Edit',
        onClick: () => undefined,
      },
      {
        icon: DeleteForever,
        title: 'Delete',
        onClick: () => undefined,
      },
    ],
  },
};

export const WithMenuNoIcon: Story = {
  args: {
    title: 'Card Title',
    description: 'Card description',
    actions: [
      {
        icon: Edit,
        title: 'Edit',
        onClick: () => undefined,
      },
      {
        icon: DeleteForever,
        title: 'Delete',
        onClick: () => undefined,
      },
    ],
  },
};

export const WithChip: Story = {
  args: {
    title: 'Card Title',
    type: 'vertical',
    description: 'Card description',
    icon: Person,
    chip: {
      label: 'Card Chip',
    },
  },
};

export const Disabled: Story = {
  args: {
    title: 'Card Title',
    type: 'vertical',
    description: 'Card description',
    disabled: true,
    icon: Person,
    chip: {
      label: 'Card Chip',
    },
  },
};
