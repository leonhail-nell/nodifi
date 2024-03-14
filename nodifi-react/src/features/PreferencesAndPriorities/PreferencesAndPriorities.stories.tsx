import { PreferencesAndPriorities } from '@/features';
import { NodifiEnumValuesAppLoanType } from '@/types/enums';
import { ApplicationDataFactory } from '@/utils/Factories';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

const meta = {
  title: 'Application Steps/Preferences & Priorities/Preferences & Priorities',
  component: PreferencesAndPriorities,
  tags: ['autodocs', 'preferences-and-priorities'],
  parameters: {
    layout: 'fullHeight',
  },
} satisfies Meta<typeof PreferencesAndPriorities>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    applicationGuid: 'd58653d2-96d8-3e74-b4d5-bb65e563d9a0',
  },
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/preferences-and-priorities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0']}>
        <Story />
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
