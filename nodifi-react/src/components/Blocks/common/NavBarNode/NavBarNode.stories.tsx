import type { Meta, StoryObj } from '@storybook/react';
import { NavBarNode } from './NavBarNode.component';

const meta = {
  title: 'Components/Blocks/Common/Nav Bar Node',
  component: NavBarNode,
  tags: ['autodocs', 'blocks'],
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=13272%3A342080&mode=dev',
    },
  },
} satisfies Meta<typeof NavBarNode>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Company: Story = {
  args: {
    title: 'Entity Name',
    abn: '12 345 678 763',
    acn: '12 345 678 934',
    kind: {
      id: '5-2',
      name: 'Company',
    },
    data: {
      primaryBorrower: false,
      nodeId: 'abc',
      kindName: 'Company',
      kindId: '5-2',
      partKindName: 'Director',
      partKindId: '4-1',
      abn: '123 456 789 11',
      acn: '123 456 789 11',
      mobileNumber: '0400 000 000',
      email: 'email@name.com',
    },
    partKind: {
      id: '3-13',
      name: 'Trustee',
    },
  },
};

export const Partnership: Story = {
  args: {
    title: 'Entity Name',
    abn: '12 345 678 934',
    kind: {
      id: '5-3',
      name: 'Partnership',
    },
    partKind: {
      id: '3-2',
      name: 'Primary Borrower',
    },
    data: {
      primaryBorrower: true,
      nodeId: 'abc',
      kindName: 'Trust',
      kindId: '5-3',
      partKindName: 'Primary Borrower',
      partKindId: '3-2',
      abn: '123 456 789 11',
      acn: '123 456 789 11',
      mobileNumber: '0400 000 000',
      email: 'email@name.com',
    },
  },
};

export const Trust: Story = {
  args: {
    title: 'Entity Name',
    abn: '12 345 678 934',
    kind: {
      id: '5-4',
      name: 'Trust',
    },
    partKind: {
      id: '3-13',
      name: 'Trustee',
    },
    data: {
      primaryBorrower: false,
      nodeId: 'abc',
      kindName: 'Trust',
      kindId: '5-4',
      partKindName: 'Trustee',
      partKindId: '3-13',
      abn: '123 456 789 11',
      acn: '123 456 789 11',
      mobileNumber: '0400 000 000',
      email: 'email@name.com',
    },
  },
};

export const Individual: Story = {
  args: {
    title: 'Entity Name',
    mobileNumber: '0400 000 000',
    email: 'name@email.com',
    kind: {
      id: '5-1',
      name: 'Individual',
    },
    partKind: {
      id: '3-4',
      name: 'Director',
    },
    data: {
      primaryBorrower: false,
      nodeId: 'abc',
      kindName: 'Individual',
      kindId: '5-1',
      partKindName: 'Director',
      partKindId: '3-4',
      abn: '123 456 789 11',
      acn: '123 456 789 11',
      mobileNumber: '0400 000 000',
      email: 'email@name.com',
    },
  },
};

export const Header: Story = {
  args: {
    title: 'Entity Name',
    heading: true,
    data: {
      primaryBorrower: false,
      nodeId: 'abc',
      kindName: 'Trust',
      kindId: '5-1',
      partKindName: 'Director',
      partKindId: '4-1',
      abn: '123 456 789 11',
      acn: '123 456 789 11',
      mobileNumber: '0400 000 000',
      email: 'email@name.com',
    },
  },
};
