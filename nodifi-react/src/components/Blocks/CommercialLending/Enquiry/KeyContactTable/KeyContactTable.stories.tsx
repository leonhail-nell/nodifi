import { RoleDataFactory } from '@/utils/Factories';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { MemoryRouter } from 'react-router-dom';
import { KeyContactTable } from './KeyContactTable.component';

const meta = {
  title: 'Components/Blocks/Commercial Lending/Enquiry/Key Contacts Table',
  component: KeyContactTable,
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/application/:application/enquiry']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  tags: ['autodocs', 'commercial-lending', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=3992-263512&mode=dev',
    },
  },
} satisfies Meta<typeof KeyContactTable>;

export default meta;

type Story = StoryObj<typeof meta>;

export const WithoutData: Story = {
  args: {
    keyContacts: [],
    isKeyContactsSuccess: true,
  },
};

export const WithData: Story = {
  args: {
    keyContacts: RoleDataFactory.examplePerson().createMany(5),
    isKeyContactsSuccess: true,
  },
};
