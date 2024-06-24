import { BusinessDataFactory } from '@/utils/Factories';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { MemoryRouter } from 'react-router-dom';
import { RelatedEntitiesTable } from './RelatedEntitiesTable.component';

const meta = {
  title: 'Components/Blocks/Commercial Lending/Enquiry/Related Entities Table',
  component: RelatedEntitiesTable,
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
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=4345-176691&mode=dev',
    },
  },
} satisfies Meta<typeof RelatedEntitiesTable>;

export default meta;

type Story = StoryObj<typeof meta>;

export const WithoutData: Story = {
  args: {
    isRelatedEntitiesSuccess: true,
    relatedEntities: [],
  },
};

export const WithData: Story = {
  args: {
    isRelatedEntitiesSuccess: true,
    relatedEntities: BusinessDataFactory.createMany(5),
  },
};
