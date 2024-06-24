import { References } from '@/features';
import { ReferencesFactory } from '@/utils/Factories';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

const meta = {
  title: 'Application Steps/References/References',
  component: References,
  tags: ['autodocs', 'references'],
  parameters: {
    layout: 'fullHeight',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1493-339682&mode=dev',
    },
  },
} satisfies Meta<typeof References>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/references/d58653d2-96d8-3e74-b4d5-bb65e563d9a0']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/references/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json(ReferencesFactory.createMany(5));
      }),
      http.get('/references/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/*', () => {
        return HttpResponse.json(ReferencesFactory.create());
      }),
    ],
  },
};

export const ConsumerIndex: Story = {
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/references/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/consumer']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/references/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json(ReferencesFactory.createMany(5));
      }),
      http.get('/references/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/*', () => {
        return HttpResponse.json(ReferencesFactory.create());
      }),
    ],
  },
};

export const ConsumerEdit: Story = {
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/references/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/:abc/consumer']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/references/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json(ReferencesFactory.createMany(5));
      }),
      http.get('/references/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/*', () => {
        return HttpResponse.json(ReferencesFactory.create());
      }),
    ],
  },
};

export const ConsumerWizard: Story = {
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/references/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/consumer/wizard']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/references/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json(ReferencesFactory.createMany(5));
      }),
      http.get('/references/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/*', () => {
        return HttpResponse.json(ReferencesFactory.create());
      }),
    ],
  },
};
