import { withMemoryRouter, withNodifiTheme } from '@/utils';
import { Person } from '@mui/icons-material';
import type { Args, Meta, StoryFn, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { CardButton } from './CardButton.component';

const meta = {
  title: 'Components/Buttons/Card Button',
  component: CardButton,
  parameters: {
    layout: 'centered',
  },
  decorators: [
    (Story: StoryFn, args: Args) => withMemoryRouter(Story, ['/broker-hub'])(args) as ReactElement,
    withNodifiTheme,
  ],
  tags: ['autodocs', 'buttons', 'cards'],
} satisfies Meta<typeof CardButton>;

type Story = StoryObj<typeof CardButton>;

export default meta;

export const Default: Story = {
  args: {
    children: 'Commercial Asset',
    icon: Person,
    variant: 'outlined',
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=11-10626&mode=design&t=6TKIcpEsiNcH2m90-4',
    },
  },
};
