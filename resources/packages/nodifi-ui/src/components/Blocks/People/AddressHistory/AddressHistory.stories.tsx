import {
  AddressHistory,
  CopyApplicantAddressHistoryDrawer,
  CopyExistingAddressDrawer,
  EditAddressDrawer,
} from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { NodifiEnumValuesOccupancySituation } from '@/types/enums';
import { AutocompleteAddressFactory, SimpleAddressFactory } from '@/utils/Factories';
import type { StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';

const meta = {
  title: 'Components/Blocks/People/Address History',
  component: AddressHistory,
  tags: ['components', 'people', 'autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=7022-117461&mode=design&t=VAxXLUvkywyidin5-0',
    },
  },
};

type Story = StoryObj<typeof AddressHistory>;

export default meta;

export const WithData: Story = {
  args: {
    addresses: [
      {
        id: '1',
        type: NodifiEnumValuesOccupancySituation.Current,
        address: {
          id: '',
          streetName: 'Street Name',
          streetNumber: '1',
          suburb: 'Suburb',
          streetType: 'Rd',
          country: 'Australia',
          fullAddress: 'Full address',
          state: 'South Australia',
          postcode: '5000',
          addressLine1: 'Address Line 1',
          addressLine2: 'Address Line 2',
        },
        endDate: null,
        startDate: null,
        assetDetails: null,
        liabilityDetails: null,
        expenseDetails: null,
        applicationGuid: '',
        situation: 'Boarder',
      },
      {
        id: '2',
        type: NodifiEnumValuesOccupancySituation.Current,
        address: {
          id: '',
          streetName: 'Street Name',
          streetNumber: '1',
          suburb: 'Suburb',
          streetType: 'Rd',
          country: 'Australia',
          fullAddress: 'Full address',
          state: 'South Australia',
          postcode: '5000',
          addressLine1: 'Address Line 1',
          addressLine2: 'Address Line 2',
        },
        endDate: null,
        startDate: null,
        assetDetails: null,
        liabilityDetails: null,
        expenseDetails: null,
        applicationGuid: '',
        situation: 'Boarder',
      },
      {
        id: '2',
        type: NodifiEnumValuesOccupancySituation.Current,
        address: {
          id: '',
          streetName: 'Street Name',
          streetNumber: '1',
          suburb: 'Suburb',
          streetType: 'Rd',
          country: 'Australia',
          fullAddress: 'Full address',
          state: 'South Australia',
          postcode: '5000',
          addressLine1: 'Address Line 1',
          addressLine2: 'Address Line 2',
        },
        endDate: null,
        startDate: null,
        assetDetails: null,
        liabilityDetails: null,
        expenseDetails: null,
        applicationGuid: '',
        situation: 'Boarder',
      },
    ],
  },
  render: function Render(args) {
    const [openEditAddress] = useModal(Modal.PeopleEditAddress);
    const [openAddAddress] = useModal(Modal.PeopleAddAddress);
    const [openCopyApplicantDrawer] = useModal(Modal.PeopleCopyApplicantAddressHistory);
    const [openCopyExistingDrawer] = useModal(Modal.PeopleCopyExistingAddress);

    return (
      <>
        <EditAddressDrawer />
        <EditAddressDrawer addAddress />
        <CopyExistingAddressDrawer />
        <CopyApplicantAddressHistoryDrawer />

        <AddressHistory
          addresses={args.addresses}
          onEdit={openEditAddress}
          onAddAddress={openAddAddress}
          onCopyExistingAddress={openCopyExistingDrawer}
          onCopyApplicantAddressHistory={openCopyApplicantDrawer}
        />
      </>
    );
  },
};

export const NoData: Story = {
  render: (args, ctx) => WithData.render!(args, ctx),
  parameters: {
    mocks: [
      http.get('/address-search/autocomplete', () => {
        return HttpResponse.json(SimpleAddressFactory.netley().createMany(8));
      }),
      http.get('/address-search/address-details', () => {
        return HttpResponse.json(AutocompleteAddressFactory.netley().create());
      }),
    ],
  },
};
