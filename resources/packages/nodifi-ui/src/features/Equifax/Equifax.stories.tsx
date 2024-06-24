import { EquifaxProductsData, equifaxReports } from '@/components';
import { AutocompleteAddressFactory, SimpleAddressFactory } from '@/utils/Factories';
import type { StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';
import { Equifax } from './Equifax.component';
import {
  equifaxPPSRSearchData,
  equifaxScoreSeekerReport,
  equifaxScoreSeekerReportComplete,
  equifaxScoreSeekerReportError,
  equifaxUserData,
} from './Equifax.fixtures';

function getRandomReportResponse() {
  const responses = [equifaxScoreSeekerReport, equifaxScoreSeekerReportError, equifaxScoreSeekerReportComplete];
  return responses[Math.floor(Math.random() * 3)];
}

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
      http.get('/equifax', () => {
        return HttpResponse.json(equifaxReports);
      }),
      http.get('/equifax/group/check', () => {
        return HttpResponse.json({ enabled: false });
      }),
      http.patch('/equifax/group/enable', () => {
        return HttpResponse.json({ enabled: true });
      }),
      http.patch('/equifax/group/disable', () => {
        return HttpResponse.json({ enabled: false });
      }),
      http.get('/address-search/autocomplete', () => {
        return HttpResponse.json(SimpleAddressFactory.netley().createMany(5));
      }),
      http.get('/address-search/address-details', () => {
        return HttpResponse.json(AutocompleteAddressFactory.netley().create());
      }),
      http.post('/equifax/score-seeker', () => {
        return HttpResponse.json(equifaxScoreSeekerReport);
      }),
      http.post('/equifax/apply', () => {
        return HttpResponse.json(equifaxScoreSeekerReport);
      }),
      http.post('/equifax/ppsr', () => {
        return HttpResponse.json(equifaxPPSRSearchData);
      }),
      http.get('/equifax/products', () => {
        return HttpResponse.json(EquifaxProductsData);
      }),
      http.get('/equifax/**', () => {
        return HttpResponse.json(getRandomReportResponse());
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
