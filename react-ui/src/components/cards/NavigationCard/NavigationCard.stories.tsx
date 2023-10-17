import { withNodifiTheme } from '@/utils/common/withNodifiTheme';
import { DeleteForever, Edit, Person } from '@mui/icons-material';
import type { Meta, StoryObj } from '@storybook/react';
import { NavigationCard } from '.';

const meta = {
  title: 'Components/Cards/Navigation Card',
  component: NavigationCard,
  parameters: {
    layout: 'centered',
  },
  decorators: [withNodifiTheme],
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
    NavigationCardMenuProps: {
      menuItems: [
        {
          icon: Edit,
          text: 'Edit',
          onClick: () => undefined,
        },
        {
          icon: DeleteForever,
          text: 'Delete',
          onClick: () => undefined,
        },
      ],
    },
  },
};

export const WithMenuNoIcon: Story = {
  args: {
    title: 'Card Title',
    description: 'Card description',
    NavigationCardMenuProps: {
      menuItems: [
        {
          icon: Edit,
          text: 'Edit',
          onClick: () => undefined,
        },
        {
          icon: DeleteForever,
          text: 'Delete',
          onClick: () => undefined,
        },
      ],
    },
  },
};
