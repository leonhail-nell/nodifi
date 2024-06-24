import { ReferenceItem } from '@/components';
import { Divider, Stack } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Blocks/References/Reference Item',
  component: ReferenceItem,
  tags: ['autodocs', 'blocks'],
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=1454%3A272231&mode=dev',
    },
  },
} satisfies Meta<typeof ReferenceItem>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    name: 'John Smith',
    title: 'Accountant',
    company: 'Company',
    addressOne: '1245 6th Ave',
    addressTwo: 'San Francisco, CA 94122',
    phone: '0404 113 456',
    email: 'john.smith@email.com',
  },
};

export const MissingData: Story = {
  args: {
    name: 'John Smith',
    title: 'Accountant',
    addressOne: '1245 6th Ave, San Francisco, CA 94122',
    phone: '0404 113 456',
  },
};

export const Truncated: Story = {
  args: {
    name: 'John Smith',
    title: 'Accountant',
    addressOne: '1245 A Street With A Really Long Name',
    addressTwo: 'San Francisco, CA 94122',
    phone: '0404 113 456',
    email: 'a.really.long.email.address@that.truncates',
    maxWidth: 200,
  },
};

export const TwoItems: Story = {
  args: Default.args,
  render(args) {
    return (
      <Stack divider={<Divider />}>
        <ReferenceItem {...args} />
        <ReferenceItem {...args} />
      </Stack>
    );
  },
};
