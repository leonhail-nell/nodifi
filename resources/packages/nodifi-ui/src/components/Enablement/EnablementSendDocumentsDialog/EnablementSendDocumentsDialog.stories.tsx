import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { useNotifications } from '@/providers';
import { ApplicationDataFactory, IndividualDetailsDataFactory } from '@/utils/Factories';
import { Button, Stack } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { EnablementSendDocumentsDialog } from './EnablementSendDocumentsDialog.component';

const EnablementSendDocumentsApplicationData: App.Data.Applications.ApplicationData = ApplicationDataFactory.create();
const EnablementSendDocumentsPeopleData = IndividualDetailsDataFactory.createMany(9, { mobileNumber: '0400 000 000' });

const meta = {
  title: 'Features/Enablement/Enablement Send Documents Dialog',
  component: EnablementSendDocumentsDialog,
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
        <Stack alignContent={'center'}>
          <Button variant={'contained'} onClick={() => open()}>
            Send Documents
          </Button>
          <EnablementSendDocumentsDialog
            application={EnablementSendDocumentsApplicationData}
            people={EnablementSendDocumentsPeopleData}
            onSubmit={handleSendDocuments}
          />
        </Stack>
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
} satisfies Meta<typeof EnablementSendDocumentsDialog>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    application: EnablementSendDocumentsApplicationData,
    people: EnablementSendDocumentsPeopleData,
  },
};
