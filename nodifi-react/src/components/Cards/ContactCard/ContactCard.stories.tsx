import type { Meta, StoryObj } from '@storybook/react';
import { ContactCard } from '.';

const meta = {
  title: 'Components/Cards/Contact Card',
  component: ContactCard,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
  tags: ['autodocs', 'cards'],
} satisfies Meta<typeof ContactCard>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    team: 'Broker Success Managers',
    image: 'PeterFullwood',
    name: 'Peter Fullwood',
    role: 'Broker Success Manager',
    email: 'peter.fullwood@lmg.broker',
    phone: '1234 567 123',
  },
};
