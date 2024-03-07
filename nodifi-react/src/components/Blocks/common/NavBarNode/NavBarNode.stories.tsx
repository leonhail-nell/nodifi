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
  },
};

export const Header: Story = {
  args: {
    title: 'Entity Name',
    heading: true,
  },
};
