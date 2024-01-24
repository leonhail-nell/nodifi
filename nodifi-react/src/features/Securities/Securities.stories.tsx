import { Securities } from '@/features';
import { SecuritiesFactory } from '@/utils/Factories';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

const meta = {
  title: 'Application Steps/Securities/Securities',
  component: Securities,
  tags: ['autodocs', 'securities'],
  parameters: {
    layout: 'fullHeight',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1493-339677&mode=dev',
    },
  },
} satisfies Meta<typeof Securities>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    applicationGuid: 'd58653d2-96d8-3e74-b4d5-bb65e563d9a0',
  },
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json(SecuritiesFactory.createMany(5));
      }),
      http.get('/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/*', () => {
        return HttpResponse.json(SecuritiesFactory.create());
      }),
    ],
  },
};

export const BrokerIndex: Story = {
  args: {
    applicationGuid: 'd58653d2-96d8-3e74-b4d5-bb65e563d9a0',
  },
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json(SecuritiesFactory.createMany(5));
      }),
      http.get('/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/*', () => {
        return HttpResponse.json(SecuritiesFactory.create());
      }),
    ],
  },
};

export const BrokerCreate: Story = {
  args: {
    applicationGuid: 'd58653d2-96d8-3e74-b4d5-bb65e563d9a0',
  },
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/create']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json(SecuritiesFactory.createMany(5));
      }),
      http.get('/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/*', () => {
        return HttpResponse.json(SecuritiesFactory.create());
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
      <MemoryRouter initialEntries={['/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/consumer']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json(SecuritiesFactory.createMany(5));
      }),
      http.get('/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/*', () => {
        return HttpResponse.json(SecuritiesFactory.create());
      }),
    ],
  },
};

export const ConsumerIndexNoResults: Story = {
  args: {
    applicationGuid: 'd58653d2-96d8-3e74-b4d5-bb65e563d9a0',
  },
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/consumer']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json(SecuritiesFactory.createMany(0));
      }),
    ],
  },
};

export const ConsumerWizard: Story = {
  args: {
    applicationGuid: 'd58653d2-96d8-3e74-b4d5-bb65e563d9a0',
  },
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/consumer/wizard']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json(SecuritiesFactory.createMany(5));
      }),
      http.get('/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/*', () => {
        return HttpResponse.json(SecuritiesFactory.create());
      }),
    ],
  },
};
