import { withBaseProviders, withMockService } from '@/utils';
import { BusinessEntityDataFactory, SearchResultsDataFactory } from '@/utils/Factories';
import { withNodifiTheme } from '@/utils/common/withNodifiTheme';
import type { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { AbnLookup } from './AbnLookup.component';

const meta = {
  title: 'Features/Abn Lookup/Abn Lookup',
  component: AbnLookup,
  decorators: [
    (Story, args) => withBaseProviders(Story, { baseUrl: 'http://localhost/', token: '' })(args) as ReactElement,
    withNodifiTheme,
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
        endpoint: 'http://localhost/abr/search/name',
        response: SearchResultsDataFactory.createMany(20),
      },
      {
        method: 'get',
        endpoint: 'http://localhost/abr/search/abn',
        response: BusinessEntityDataFactory.createMany(1),
      },
    ],
  },
};
