import { NodifiBrokerBibleEnumsIndustry, NodifiEnumKindsBusiness } from '@/types/enums';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { MemoryRouter } from 'react-router-dom';
import { PrimaryBorrowerSummary } from './PrimaryBorrowerSummary.component';

const meta = {
  title: 'Components/Blocks/Commercial Lending/Enquiry/Primary Borrower Summary',
  component: PrimaryBorrowerSummary,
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

export const WithoutData: Story = {
  args: {
    openModal: () => {},
    activeBorrower: {
      id: '',
      abn: '',
      acn: '',
      legalEntityName: '',
      businessName: '',
      industry: null,
      entityType: NodifiEnumKindsBusiness.Company,
      website: '',
      abnRegistrationDate: null,
      gstRegistrationDate: null,
      businessNotes: '',
      address: {
        placeId: undefined,
        streetNumber: '',
        streetName: '',
        streetType: '',
        suburb: '',
        state: '',
        postcode: '',
        fullAddress: '123 Fake Street, Fakeville',
      },
    },
  },
  decorators: [
    (Story: StoryFn) => {
      return (
        <MemoryRouter initialEntries={['/application/:application/enquiry']}>
          <Story />
        </MemoryRouter>
      );
    },
  ],
};

export const WithData: Story = {
  args: {
    openModal: () => {},
    activeBorrower: {
      id: '1',
      abn: '12 234 567 891',
      acn: '123 456 789',
      legalEntityName: 'Entity Name',
      businessName: 'Test Business',
      industry: NodifiBrokerBibleEnumsIndustry.Accounting,
      entityType: NodifiEnumKindsBusiness.Company,
      website: 'www.test-business.net',
      businessNotes: 'Business notes!',
      gstRegistrationDate: new Date(),
      abnRegistrationDate: new Date(),
      address: {
        placeId: undefined,
        streetNumber: '123',
        streetName: 'Fake',
        streetType: 'Street',
        suburb: 'Fakeville',
        state: 'SA',
        postcode: '5000',
        fullAddress: '123 Fake Street, Fakeville',
      },
    },
  },
  decorators: [
    (Story: StoryFn) => {
      return (
        <MemoryRouter initialEntries={['/application/:application/enquiry']}>
          <Story />
        </MemoryRouter>
      );
    },
  ],
};
