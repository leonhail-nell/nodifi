import { PageTitle, Steps } from '@/components';
import { LenderResultsLogo } from '@/constants';
import { Add, EditOutlined } from '@mui/icons-material';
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

export const Logo: Story = {
  args: {
    logo: {
      src: LenderResultsLogo.nodifi,
      alt: 'Equifax',
    },
    actions: [
      {
        label: 'Button',
      },
    ],
  },
};

export const Icon: Story = {
  args: {
    title: 'Page Title',
    iconButton: {
      icon: EditOutlined,
    },
  },
};

export const StatusChip: Story = {
  args: {
    title: 'Page Title',
    statusChip: {
      label: 'My Test Status',
      props: { variant: 'info' },
    },
  },
};
