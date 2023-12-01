import { BusinessEntityDataFactory, SearchResultsDataFactory } from '@/utils/Factories';
import type { Meta, StoryObj } from '@storybook/react';
import { AbnLookup } from './AbnLookup.component';

const meta = {
  title: 'Features/Abn Lookup/Abn Lookup',
  component: AbnLookup,
  decorators: [],
  tags: ['autodocs', 'abn'],
} satisfies Meta<typeof AbnLookup>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/MyzOd4YFDBnVRl70mKGLoC/Nodifi-Inertia-Frontend?type=design&node-id=376-42007&mode=design&t=WugkK19rrKdxP49G-0',
    },
    mocks: [
      {
        method: 'get',
        endpoint: '/abr/search/name',
        response: SearchResultsDataFactory.createMany(20),
      },
      {
        method: 'get',
        endpoint: '/abr/search/abn',
        response: BusinessEntityDataFactory.createMany(1),
      },
    ],
  },
};
