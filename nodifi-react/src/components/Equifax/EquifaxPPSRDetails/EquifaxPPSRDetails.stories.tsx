import { EquifaxPPSRDetails } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  component: EquifaxPPSRDetails,
  title: 'Equifax/Blocks/Equifax PPSR Details',
  tags: ['autodocs', 'blocks'],
  parameters: {
    layout: 'fullHeight',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=25907-52326&t=lAokKiRjqLvpDj90-0',
    },
  },
} satisfies Meta<typeof EquifaxPPSRDetails>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    date: '2024-03-23',
    user: 'testing.user',
    equifaxId: '240516-37BDC-A7EBD',
    numberType: 'MotorVehicleManufacturersNumber',
    searchTerm: 'JDAG100S000732580',
    collateralClass: 'Motor Vehicle',
    registrations: [],
    validateVIN: false,
  },
};
