import { PageContainer } from '@/components';
import { ApplicationDataFactory } from '@/utils/Factories';
import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { ApplicationHeader } from './ApplicationHeader.component';

const ApplicationData = ApplicationDataFactory.create();

const meta = {
  component: ApplicationHeader,
  title: 'Features/Enablement/Header',
  decorators: [
    (Story) => (
      <PageContainer disableGutters={false}>
        <Story />
      </PageContainer>
    ),
  ],
  parameters: {
    layout: 'fullHeight',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=29937-579869&t=Qlf7hD9augZE8iKp-0',
    },
    mocks: [
      http.get(`applications/${ApplicationData.guid}`, () => {
        return HttpResponse.json(ApplicationData);
      }),
    ],
  },
  tags: ['features', 'AppicationDetailsHeader', 'autodocs'],
} satisfies Meta<typeof ApplicationHeader>;

type Story = StoryObj<typeof ApplicationHeader>;

export default meta;

export const Default: Story = {
  args: {
    application: ApplicationData.guid,
  },
};
