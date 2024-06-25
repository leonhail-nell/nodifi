import { EnumsCommercialLendingAnzsicDescription, NodifiEnumKindsBusiness } from '@/types/enums';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { MemoryRouter } from 'react-router-dom';
import { PrimaryEntitySummary } from './PrimaryEntitySummary.component';

const meta = {
  title: 'Components/Blocks/Commercial Lending/Enquiry/Primary Entity Summary',
  component: PrimaryEntitySummary,
  tags: ['autodocs', 'commercial-lending', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=2826-155478&mode=dev',
    },
  },
} satisfies Meta<typeof PrimaryEntitySummary>;

export default meta;

type Story = StoryObj<typeof meta>;

export const WithoutData: Story = {
  args: {
    openModal: () => {},
    activeBorrower: {
      id: '',
      abn: '',
      acn: '',
      name: '',
      legalEntityName: '',
      businessName: '',
      industry: null,
      entityType: {
        name: 'Company',
        id: NodifiEnumKindsBusiness.Company,
      },
      website: '',
      abnRegistrationDate: null,
      gstRegistrationDate: null,
      businessNotes: '',
      address: {
        id: null,
        streetNumber: '',
        streetName: '',
        streetType: '',
        suburb: '',
        state: null,
        postcode: '',
        country: null,
        fullAddress: '123 Fake Street, Fakeville',
        addressLine1: '123 Fake Street',
        addressLine2: 'Fakeville, South Australia, 500',
      },
      financialScorecardId: '',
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
      name: 'Test Business',
      legalEntityName: 'Entity Name',
      businessName: 'Test Business',
      industry: EnumsCommercialLendingAnzsicDescription.AdultCommunityAndOtherEducationNec,
      entityType: {
        name: 'Company',
        id: NodifiEnumKindsBusiness.Company,
      },
      website: 'www.test-business.net',
      businessNotes: 'Business notes!',
      gstRegistrationDate: new Date().toString(),
      abnRegistrationDate: new Date().toString(),
      address: {
        id: null,
        streetNumber: '123',
        streetName: 'Fake',
        streetType: 'Street',
        suburb: 'Fakeville',
        state: 'South Australia',
        postcode: '5000',
        country: 'Australia',
        fullAddress: '123 Fake Street, Fakeville',
        addressLine1: '123 Fake Street',
        addressLine2: 'Fakeville, South Australia, 500',
      },
      financialScorecardId: '2',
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
