import {
  AddressHistory,
  CopyApplicantAddressHistoryDrawer,
  CopyExistingAddressDrawer,
  EditAddressDrawer,
} from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { AutocompleteAddressFactory, SimpleAddressFactory } from '@/utils/Factories';
import type { StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { FormProvider, useForm } from 'react-hook-form';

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
        type: 'Postal Address',
        address: '123 Street Name, Suburb, South Australia 5000',
        from: null,
        to: null,
      },
      {
        id: '2',
        type: 'Current Address',
        address: '123 Street Name, Suburb, South Australia 5000',
        from: '01/01/2010',
        to: null,
      },
      {
        id: '3',
        type: 'Previous Address',
        address: '123 Street Name, Suburb, South Australia 5000',
        from: '01/01/2000',
        to: '01/01/2010',
      },
    ],
  },
  render: function Render(args) {
    const [openEditAddress] = useModal(Modal.PeopleEditAddress);
    const [openAddAddress] = useModal(Modal.PeopleAddAddress);
    const [openCopyApplicantDrawer] = useModal(Modal.PeopleCopyApplicantAddressHistory);
    const [openCopyExistingDrawer] = useModal(Modal.PeopleCopyExistingAddress);
    const methods = useForm({
      mode: 'onChange',
    });

    return (
      <FormProvider {...methods}>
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
      </FormProvider>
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
