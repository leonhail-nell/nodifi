import { MockClient, withBaseProviders } from '@/utils';
import { Person } from '@mui/icons-material';
import type { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { withNodifiTheme } from '../../../utils/common/withNodifiTheme';
import { CardButton } from './CardButton.component';

const meta = {
  title: 'Components/Buttons/Card Button',
  component: CardButton,
  parameters: {
    layout: 'centered',
  },
  decorators: [(Story, args) => withBaseProviders(Story, client)(args) as ReactElement, withNodifiTheme],
  tags: ['autodocs', 'buttons', 'cards'],
} satisfies Meta<typeof CardButton>;

const client = new MockClient().mockEndpoint('get', 'ping').withResponse({
  ping: 'pong',
});

type Story = StoryObj<typeof CardButton>;

export default meta;

export const Default: Story = {
  args: {
    children: 'Commercial Asset',
    icon: Person,
    variant: 'outlined',
  },
};
