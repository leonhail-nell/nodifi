import { BusinessEntityDataFactory, SearchResultsDataFactory } from '@/utils/Factories';
import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { AbnLookupFeature } from './AbnLookup.component';

const meta = {
  title: 'Features/Abn Lookup/Abn Lookup',
  component: AbnLookupFeature,
  decorators: [],
  tags: ['autodocs', 'abn'],
} satisfies Meta<typeof AbnLookupFeature>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1052-42692',
    },
    mocks: [
      http.get('/abr/search/abn', () => {
        return HttpResponse.json(BusinessEntityDataFactory.createMany(1));
      }),
      http.get('/abr/search/name', () => {
        return HttpResponse.json(SearchResultsDataFactory.createMany(150));
      }),
    ],
  },
};
