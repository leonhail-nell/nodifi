import { NavigationProvider } from '@/providers';
import { NodifiEnumValuesAppLoanType } from '@/types/enums';
import { ApplicationDataFactory, BusinessDataFactory, KindDataFactory, PeopleDataFactory } from '@/utils/Factories';
import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { MemoryRouter, Route, Routes } from 'react-router-dom';
import { NavigationSidebar } from './NavigationSidebar.component';

const meta = {
  title: 'Components/Common/Navigation Sidebar',
  component: NavigationSidebar,
  tags: ['autodocs', 'sidebar', 'navigation'],
  parameters: {
    layout: 'fullHeight',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=13272-339966&mode=dev',
    },
  },
  args: {},
} satisfies Meta<typeof NavigationSidebar>;

export default meta;

type Story = StoryObj<typeof meta>;

export const ConsumerEfB2bAll001: Story = {
  args: {},
  decorators: [
    () => (
      <MemoryRouter initialEntries={['/d58653d2-96d8-3e74-b4d5-bb65e563d9a0']}>
        <Routes>
          <Route path="/" element={<NavigationProvider />}>
            <Route path=":application" element={<></>}>
              <Route path=":entity" element={<></>} />
            </Route>
          </Route>
        </Routes>
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json({
          ...ApplicationDataFactory.create(),
          type: NodifiEnumValuesAppLoanType.ConsumerAsset,
        });
      }),
    ],
  },
};

export const CommercialEfB2bAll001: Story = {
  args: {},
  decorators: [
    () => (
      <MemoryRouter initialEntries={['/d58653d2-96d8-3e74-b4d5-bb65e563d9a0']}>
        <Routes>
          <Route path="/" element={<NavigationProvider />}>
            <Route path=":application" element={<></>}>
              <Route path=":entity" element={<></>} />
            </Route>
          </Route>
        </Routes>
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json({
          ...ApplicationDataFactory.create(),
          type: NodifiEnumValuesAppLoanType.CommercialAsset,
        });
      }),
    ],
  },
};

export const CommercialLendingGuided001: Story = {
  args: {},
  decorators: [
    () => (
      <MemoryRouter initialEntries={['/d58653d2-96d8-3e74-b4d5-bb65e563d9a0']}>
        <Routes>
          <Route path="/" element={<NavigationProvider />}>
            <Route path=":application" element={<></>}>
              <Route path=":entity" element={<></>} />
            </Route>
          </Route>
        </Routes>
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json({
          ...ApplicationDataFactory.create(),
          type: NodifiEnumValuesAppLoanType.CommercialAsset,
        });
      }),
    ],
  },
};

export const EntitiesBusiness001: Story = {
  args: {},
  decorators: [
    () => (
      <MemoryRouter initialEntries={['/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/1']}>
        <Routes>
          <Route path="/" element={<NavigationProvider />}>
            <Route path=":application" element={<></>}>
              <Route path=":entity" element={<></>} />
            </Route>
          </Route>
        </Routes>
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json({
          ...ApplicationDataFactory.create(),
          type: NodifiEnumValuesAppLoanType.CommercialAsset,
        });
      }),
      http.get('/nodes/1', () => {
        return HttpResponse.json({
          ...BusinessDataFactory.create(),
          parentPartKind: { ...KindDataFactory.create(), id: '5-1' },
        });
      }),
    ],
  },
};

export const EntitiesBusiness002: Story = {
  args: {},
  decorators: [
    () => (
      <MemoryRouter initialEntries={['/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/1']}>
        <Routes>
          <Route path="/" element={<NavigationProvider />}>
            <Route path=":application" element={<></>}>
              <Route path=":entity" element={<></>} />
            </Route>
          </Route>
        </Routes>
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json({
          ...ApplicationDataFactory.create(),
          type: NodifiEnumValuesAppLoanType.CommercialAsset,
        });
      }),
      http.get('/nodes/1', () => {
        return HttpResponse.json({
          ...BusinessDataFactory.create(),
          parentPartKind: { ...KindDataFactory.create(), id: '5-1' },
        });
      }),
    ],
  },
};

export const EntitiesPeople001: Story = {
  args: {},
  decorators: [
    () => (
      <MemoryRouter initialEntries={['/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/1']}>
        <Routes>
          <Route path="/" element={<NavigationProvider />}>
            <Route path=":application" element={<></>}>
              <Route path=":entity" element={<></>} />
            </Route>
          </Route>
        </Routes>
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json({
          ...ApplicationDataFactory.create(),
          type: NodifiEnumValuesAppLoanType.CommercialAsset,
        });
      }),
      http.get('/nodes/1', () => {
        return HttpResponse.json({
          ...PeopleDataFactory.create(),
          parentPartKind: { ...KindDataFactory.create(), id: '4-1' },
        });
      }),
    ],
  },
};

export const EnittiesPeople002: Story = {
  args: {},
  decorators: [
    () => (
      <MemoryRouter initialEntries={['/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/1']}>
        <Routes>
          <Route path="/" element={<NavigationProvider />}>
            <Route path=":application" element={<></>}>
              <Route path=":entity" element={<></>} />
            </Route>
          </Route>
        </Routes>
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/applications/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json({
          ...ApplicationDataFactory.create(),
          type: NodifiEnumValuesAppLoanType.CommercialAsset,
        });
      }),
      http.get('/nodes/1', () => {
        return HttpResponse.json({
          ...PeopleDataFactory.create(),
          parentPartKind: { ...KindDataFactory.create(), id: '4-1' },
        });
      }),
    ],
  },
};
