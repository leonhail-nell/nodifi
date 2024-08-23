import { PageContainer } from '@/components';
import { useNotifications } from '@/providers';
import type { StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { EnablementHeader } from './EnablementHeader.component';
import { EnablementHeaderApplicationData } from './EnablementHeader.fixtures';

const meta = {
  component: EnablementHeader,
  title: 'Features/Enablement/Enablement Header',
  decorators: [
    () => {
      const { addNotification } = useNotifications();

      const handleSubmit = (name: string) => {
        addNotification({
          title: name,
          severity: 'warning',
        });
      };

      return (
        <PageContainer disableGutters={false}>
          <EnablementHeader
            guid={EnablementHeaderApplicationData.guid}
            onEditStatus={() => handleSubmit('Edit Status and Stage')}
            onSubmitToLender={() => handleSubmit('Submit to Lender')}
            onEditApplication={() => handleSubmit('Edit Application')}
            onSendDocuments={() => handleSubmit('Send Documents')}
            onPrintApplication={() => handleSubmit('Print Application')}
            onChangeApplicationType={() => handleSubmit('Change Application Type')}
          />
        </PageContainer>
      );
    },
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
  tags: ['features', 'EnablementHeader'],
};

type Story = StoryObj<typeof EnablementHeader>;

export default meta;

export const Default: Story = {
  args: {
    guid: EnablementHeaderApplicationData.guid,
    onEditStatus: () => {},
    onSubmitToLender: () => {},
    onEditApplication: () => {},
    onSendDocuments: () => {},
    onPrintApplication: () => {},
    onChangeApplicationType: () => {},
  },
};
