import { LenderDataFactory } from '@/utils/Factories';
import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { EditScenarioEntity } from './EditScenarioEntity.component';

const meta = {
  title: 'Components/Blocks/Commercial Lending/Scenarios/EditScenarioEntity',
  component: EditScenarioEntity,
  tags: ['autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=23063%3A12794&mode=dev',
    },
  },
} satisfies Meta<typeof EditScenarioEntity>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  parameters: {
    mocks: [
      http.get('/commercial-lenders', () => {
        return HttpResponse.json(LenderDataFactory.createMany(8));
      }),
    ],
  },
};
