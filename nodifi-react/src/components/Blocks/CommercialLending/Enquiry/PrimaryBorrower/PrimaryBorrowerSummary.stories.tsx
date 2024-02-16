import { BusinessDataFactory } from '@/utils/Factories';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { MemoryRouter } from 'react-router-dom';
import { PrimaryBorrowerSummary } from './PrimaryBorrowerSummary.component';

const meta = {
  title: 'Components/Blocks/Commercial Lending/Enquiry/Primary Borrower Summary',
  component: PrimaryBorrowerSummary,
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/enquiry/:application']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  tags: ['autodocs', 'commercial-lending', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=2826-155478&mode=dev',
    },
  },
} satisfies Meta<typeof PrimaryBorrowerSummary>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};

export const WithData: Story = {
  args: {
    activeBorrower: BusinessDataFactory.create(),
  },
};
