import { PageTitleWithIcon } from '@/components';
import { Dashboard } from '@mui/icons-material';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Common/Page Title With Icon',
  component: PageTitleWithIcon,
  decorators: [],
  tags: ['autodocs', 'blocks'],
} satisfies Meta<typeof PageTitleWithIcon>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    title: 'Title Text',
    icon: Dashboard,
  },
};
