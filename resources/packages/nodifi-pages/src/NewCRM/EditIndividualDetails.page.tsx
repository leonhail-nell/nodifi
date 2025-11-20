import {
  ArchiveIndividualDialog,
  EditIndividualDetailsForm,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useModal,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { useNavigate } from 'react-router-dom';

const EditIndividualDetails = () => {
  const navigate = useNavigate();
  const [open] = useModal(Modal.ArchiveIndividualDialog);

  const handleSave = useCallback(() => {
    console.log('Save');
  }, []);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <NavigationBack title={'Back'} to={'../'} />
        <PageTitle title={'Edit Details'} />
      </PageHeader>
      <PageContent>
        <EditIndividualDetailsForm />
      </PageContent>
      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(`../`),
        }}
        tertiaryAction={{
          text: 'Archive',
          onClick: open,
        }}
      />
      <ArchiveIndividualDialog />
    </PageContainer>
  );
};

export default EditIndividualDetails;
