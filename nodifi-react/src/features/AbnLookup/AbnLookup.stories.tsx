import { withBaseProviders, withMockService } from '@/utils';
import { BusinessEntityDataFactory, SearchResultsDataFactory } from '@/utils/Factories';
import type { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { AbnLookup } from './AbnLookup.component';

const meta = {
  title: 'Features/Abn Lookup/Abn Lookup',
  component: AbnLookup,
  decorators: [
    (Story, args) => withBaseProviders(Story, { baseUrl: '', token: '' })(args) as ReactElement,
    withMockService,
  ],
  tags: ['autodocs', 'abn'],
} satisfies Meta<typeof AbnLookup>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
  parameters: {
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
