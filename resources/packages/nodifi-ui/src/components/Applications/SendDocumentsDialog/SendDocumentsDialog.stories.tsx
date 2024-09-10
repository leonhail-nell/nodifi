import { PageContainer } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { useNotifications } from '@/providers';
import { ApplicationDataFactory, IndividualDetailsDataFactory } from '@/utils/Factories';
import { Button } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { SendDocumentsDialog } from './SendDocumentsDialog.component';

const SendDocumentsApplicationData: App.Data.Applications.ApplicationData = ApplicationDataFactory.create();
const SendDocumentsPeopleData = IndividualDetailsDataFactory.createMany(9, { mobileNumber: '0400 000 000' });

const meta = {
  title: 'Features/Enablement/Send Documents Dialog',
  component: SendDocumentsDialog,
  decorators: [
    () => {
      const [open] = useModal(Modal.EnablementSendDocumentsDialog);
      const { addNotification } = useNotifications();

      const handleSendDocuments = async ({ documents }: { documents: string[] }) => {
        addNotification({
          title: documents.length === 1 ? `Sending ${documents}` : 'Sending Privacy and Fact Find',
          severity: 'info',
        });
      };
      return (
        <PageContainer disableGutters={false}>
          <Button variant={'contained'} onClick={() => open()}>
            Send Documents
          </Button>
          <SendDocumentsDialog
            application={SendDocumentsApplicationData}
            people={SendDocumentsPeopleData}
            onSubmit={handleSendDocuments}
          />
        </PageContainer>
      );
    },
  ],
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=29937-579869&t=Qlf7hD9augZE8iKp-0',
    },
  },
  tags: ['autodocs', 'documents', 'fact-find', 'privacy'],
} satisfies Meta<typeof SendDocumentsDialog>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    application: SendDocumentsApplicationData,
    people: SendDocumentsPeopleData,
  },
};
