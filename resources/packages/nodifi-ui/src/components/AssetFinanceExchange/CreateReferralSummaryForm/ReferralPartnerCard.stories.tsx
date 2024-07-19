import type { Meta, StoryObj } from '@storybook/react';
import { ReferralPartnerCard } from '.';

const meta = {
  title: 'Components/Asset Finance Exchange/Create Referral Summary Form/Referral Partner Card',
  component: ReferralPartnerCard,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
  tags: ['autodocs', 'cards', 'afx'],
} satisfies Meta<typeof ReferralPartnerCard>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    referralHub: {
      id: '1',
      name: 'LMG Asset Finance',
      description: 'This is a description of the referral partner.',
      supportsCoPilot: true,
      loanTypes: ['Commercial Asset', 'Consumer Asset', 'Novated Lease'],
      logoPath: 'https://via.placeholder.com/150',
      available: true,
      fees: [],
      createdAt: '2024-07-01T00:00:00Z',
      email: '',
      phone: '',
    },
  },
};

export const Selected: Story = {
  args: {
    referralHub: {
      id: '1',
      name: 'Referral Partner',
      description: 'This is a description of the referral partner.',
      supportsCoPilot: true,
      loanTypes: ['Business Funding', 'Consumer Asset', 'Novated Lease'],
      logoPath: 'https://via.placeholder.com/150',
      available: true,
      fees: [],
      createdAt: '2024-07-01T00:00:00Z',
      email: '',
      phone: '',
    },
    selected: '1',
  },
};

export const Closed: Story = {
  args: {
    referralHub: {
      id: '1',
      name: 'LMG Asset Finance',
      description: 'This is a description of the referral partner.',
      supportsCoPilot: true,
      loanTypes: ['Commercial Asset', 'Consumer Asset', 'Novated Lease'],
      logoPath: 'https://via.placeholder.com/150',
      available: false,
      fees: [],
      createdAt: '2024-07-01T00:00:00Z',
      email: '',
      phone: '',
    },
  },
};
