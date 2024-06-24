import { CommercialEntityDataFactory } from '@/utils/Factories/data/applicationForms/Enquiry/commercialEntityDataFactory';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { MemoryRouter } from 'react-router-dom';
import { EntitySearch } from './EntitySearch.component';

const meta = {
  title: 'Components/Blocks/Commercial Lending/Enquiry/Entity Search',
  component: EntitySearch,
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
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=3992-263833&mode=dev',
    },
  },
} satisfies Meta<typeof EntitySearch>;

export default meta;

type Story = StoryObj<typeof meta>;

export const WithoutData: Story = {
  args: {
    entities: [],
    onClick: () => {},
  },
};

export const WithData: Story = {
  args: {
    entities: CommercialEntityDataFactory.createMany(5),
    onClick: () => {},
  },
};
