import type { Meta, StoryObj } from '@storybook/react';
import { Node } from './Node.component';

const meta = {
  title: 'Components/Common/Node',
  component: Node,
  tags: ['autodocs', 'sidebar', 'navigation'],
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: '',
    },
  },
  args: {},
} satisfies Meta<typeof Node>;

export default meta;

type Story = StoryObj<typeof meta>;

export const NavigationBarNode: Story = {
  args: {
    hideDeleteAction: true,
    data: {
      primaryBorrower: false,
      nodeId: '1',
      kindName: 'Company',
      kindId: '3-2',
      partKindName: 'Trustee',
      partKindId: '4-2',
      abn: '12345678901',
      acn: '123456789',
      mobileNumber: '0412345678',
      email: 'user@email.com',
    },
  },
};

export const RoleTreeNode: Story = {
  args: {
    roleTreeNode: true,
    data: {
      primaryBorrower: false,
      nodeId: '1',
      kindName: 'Company',
      kindId: '3-2',
      partKindName: 'Trustee',
      partKindId: '4-2',
      abn: '12345678901',
      acn: '123456789',
      mobileNumber: '0412345678',
      email: 'user@email.com',
    },
  },
};

export const NodeHideDeleteAction: Story = {
  args: {
    roleTreeNode: true,
    hideDeleteAction: true,
    data: {
      primaryBorrower: false,
      nodeId: '1',
      kindName: 'Company',
      kindId: '3-2',
      partKindName: 'Trustee',
      partKindId: '4-2',
      abn: '12345678901',
      acn: '123456789',
      mobileNumber: '0412345678',
      email: 'user@email.com',
    },
  },
};

export const NodePrimary: Story = {
  args: {
    primary: true,
    roleTreeNode: true,
    hideDeleteAction: true,
    data: {
      primaryBorrower: true,
      nodeId: '1',
      kindName: 'Company',
      kindId: '3-2',
      partKindName: 'Trustee',
      partKindId: '4-2',
      abn: '12345678901',
      acn: '123456789',
      mobileNumber: '0412345678',
      email: 'user@email.com',
    },
  },
};
