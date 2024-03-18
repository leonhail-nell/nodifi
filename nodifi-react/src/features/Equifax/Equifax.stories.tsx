import { equifaxReports } from '@/components';
import { GroupDataFactory } from '@/utils/Factories';
import type { StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';
import { Equifax } from './Equifax.component';
import { equifaxUserData } from './Equifax.fixtures';

const meta = {
  title: 'Features/Equifax/Equifax',
  component: Equifax,
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/equifax']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  parameters: {
    mocks: [
      http.get('/users/current-user', () => {
        return HttpResponse.json(equifaxUserData);
      }),
      http.get('/equifax-reports', () => {
        return HttpResponse.json(equifaxReports);
      }),
      http.get('/equifax/group/**/check', () => {
        return HttpResponse.json(GroupDataFactory.create({ canUseEquifax: false }));
      }),
      http.patch('/equifax/group/**/enable', () => {
        return HttpResponse.json(GroupDataFactory.create({ canUseEquifax: true }));
      }),
      http.patch('/equifax/group/**/disable', () => {
        return HttpResponse.json(GroupDataFactory.create({ canUseEquifax: false }));
      }),
    ],
  },
  tags: ['features', 'Equifax'],
};

type Story = StoryObj<typeof Equifax>;

export default meta;

export const Default: Story = {
  args: {},
};
