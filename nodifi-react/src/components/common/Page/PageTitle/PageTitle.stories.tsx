import { PageTitle, Steps } from '@/components';
import { Add } from '@mui/icons-material';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Common/Page Title',
  component: PageTitle,
  decorators: [],
  tags: ['autodocs', 'blocks'],
} satisfies Meta<typeof PageTitle>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    title: 'Page Title',
    subtitle: 'Sub Title',
    actions: [
      {
        label: 'Action 1',
        icon: Add,
      },
      {
        label: 'Action 2',
        icon: Add,
      },
    ],
    subaction: <Steps steps={2} index={0} />,
  },
};
