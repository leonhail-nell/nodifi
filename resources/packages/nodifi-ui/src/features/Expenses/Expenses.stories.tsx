import { Expenses } from '@/features';
import { expenses } from '@/pages/ConsumerAsset/Expenses/Expenses.fixture';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

const meta = {
  title: 'Application Steps/Expenses/Expenses',
  component: Expenses,
  tags: ['autodocs', 'expenses'],
  parameters: {
    layout: 'fullHeight',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1454-272232&mode=dev',
    },
  },
} satisfies Meta<typeof Expenses>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    applicationGuid: 'd58653d2-96d8-3e74-b4d5-bb65e563d9a0',
  },
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/expenses/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/consumer/wizard']}>
        <Story />
      </MemoryRouter>
    ),
  ],
};

export const ConsumerWizard: Story = {
  args: {
    applicationGuid: 'd58653d2-96d8-3e74-b4d5-bb65e563d9a0',
  },
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/expenses/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/consumer/wizard']}>
        <Story />
      </MemoryRouter>
    ),
  ],
};

export const BrokerWizard: Story = {
  args: {
    applicationGuid: 'd58653d2-96d8-3e74-b4d5-bb65e563d9a0',
  },
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/expenses/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/wizard']}>
        <Story />
      </MemoryRouter>
    ),
  ],
};

export const BrokerIndex: Story = {
  args: {
    applicationGuid: 'd58653d2-96d8-3e74-b4d5-bb65e563d9a0',
  },
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/expenses/d58653d2-96d8-3e74-b4d5-bb65e563d9a0']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/expenses/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json(expenses);
      }),
    ],
  },
};

export const BrokerIndexNoEntries: Story = {
  args: {
    applicationGuid: 'd58653d2-96d8-3e74-b4d5-bb65e563d9a0',
  },
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/expenses/d58653d2-96d8-3e74-b4d5-bb65e563d9a0']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/expenses/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json([]);
      }),
    ],
  },
};

export const ConsumerIndex: Story = {
  args: {
    applicationGuid: 'd58653d2-96d8-3e74-b4d5-bb65e563d9a0',
  },
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/expenses/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/consumer']}>
        <Story />
      </MemoryRouter>
    ),
  ],
};
