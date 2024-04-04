import { CommercialEntityDataFactory } from '@/utils/Factories';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { MemoryRouter } from 'react-router-dom';
import { PropertyDevelopmentFundingWorksheet } from './PropertyDevelopmentFundingWorksheet.component';

const meta = {
  title: 'Features/Property Development Funding Worksheet/Property Development Funding Worksheet',
  component: PropertyDevelopmentFundingWorksheet,
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/property-development-funding-worksheet']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  tags: ['features', 'autodocs'],
} satisfies Meta<typeof PropertyDevelopmentFundingWorksheet>;

export default meta;

type Story = StoryObj<typeof PropertyDevelopmentFundingWorksheet>;

export const Default: Story = {
  args: {},
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1217-77264&mode=design&t=2i2gjrQGwNNKUhkY-0',
    },
  },
};

export const WithExistingCommercialEntities: Story = {
  args: {
    previousStep: 'Parent Step',
    existingBusinesses: CommercialEntityDataFactory.createMany(5),
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1217-77264&mode=design&t=2i2gjrQGwNNKUhkY-0',
    },
  },
};
