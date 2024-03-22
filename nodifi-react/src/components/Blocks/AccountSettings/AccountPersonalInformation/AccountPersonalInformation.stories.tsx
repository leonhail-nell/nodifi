import { AccountPersonalInformation, AccountPersonalInformationData } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Blocks/Account Settings/Account Personal Information',
  component: AccountPersonalInformation,
  decorators: [],
  tags: ['autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=22112-4224&mode=design&t=NjP2bWDZYJltRNCG-0',
    },
  },
} satisfies Meta<typeof AccountPersonalInformation>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    user: AccountPersonalInformationData,
  },
};
