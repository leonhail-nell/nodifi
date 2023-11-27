import { MockClient, withBaseProviders } from '@/utils';
import { withNodifiTheme } from '@/utils/common/withNodifiTheme';
import { BusinessEntityDataFactory, SearchResultsDataFactory } from '@/utils/factories';
import type { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { AbnLookup } from './AbnLookup.component';

const meta = {
  title: 'Tools/Abn/Lookup',
  component: AbnLookup,
  decorators: [(Story, args) => withBaseProviders(Story, client)(args) as ReactElement, withNodifiTheme],
  tags: ['autodocs', 'abn'],
} satisfies Meta<typeof AbnLookup>;

const client = new MockClient()
  .mockEndpoint('get', 'abr/search/name', SearchResultsDataFactory.createMany(20))
  .mockEndpoint('get', 'abr/search/abn', BusinessEntityDataFactory.createMany(1));

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};
