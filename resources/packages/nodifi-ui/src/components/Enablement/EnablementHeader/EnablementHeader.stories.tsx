import { PageContainer } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { EnablementHeader } from './EnablementHeader.component';
import { EnablementHeaderApplicationData } from './EnablementHeader.fixtures';

const meta = {
  component: EnablementHeader,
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
      http.get(`applications/${EnablementHeaderApplicationData.guid}`, () => {
        return HttpResponse.json(EnablementHeaderApplicationData);
      }),
    ],
  },
  tags: ['features', 'EnablementHeader', 'autodocs'],
} satisfies Meta<typeof EnablementHeader>;

type Story = StoryObj<typeof EnablementHeader>;

export default meta;

export const Default: Story = {
  args: {
    guid: EnablementHeaderApplicationData.guid,
    onEditStatus: () => console.log('Edit Status and Stage'),
    onSubmitToLender: () => console.log('Submit to lender'),
    onEditApplication: () => console.log('Edit Application'),
    onSendDocuments: () => console.log('Send Documents'),
    onPrintApplication: () => console.log('Print Application'),
    onChangeApplicationType: () => console.log('Change Application Type'),
  },
};
