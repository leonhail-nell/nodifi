import { MockClient, withBaseProviders } from '@/utils';
import { withNodifiTheme } from '@/utils/common/withNodifiTheme';
import type { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { AssetInformationForm } from './AssetInformationForm.component';

const meta = {
  title: 'Feature/Quotes/Asset Information Form',
  component: AssetInformationForm,
  parameters: {},
  decorators: [(Story, args) => withBaseProviders(Story, client)(args) as ReactElement, withNodifiTheme],
  tags: ['autodocs', 'quotes', 'form'],
} satisfies Meta<typeof AssetInformationForm>;

const client = new MockClient().mockEndpoint('get', 'ping').withResponse({
  ping: 'pong',
});

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};
