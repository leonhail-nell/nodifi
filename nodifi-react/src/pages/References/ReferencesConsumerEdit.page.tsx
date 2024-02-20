import {
  DeleteDialog,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ReferenceEditor,
} from '@/components';
import { ReferenceEditorSchemaType } from '@/components/Blocks/References/ReferenceEditor/ReferenceEditor.schema';
import { Modal } from '@/constants';
import { useModal, useReference } from '@/hooks';
import { DeleteForever } from '@mui/icons-material';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const ReferencesConsumerEdit = () => {
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);
  const navigate = useNavigate();
  const { application, reference } = useParams();

  const { data } = useReference(reference || '');

  const methods = useForm<ReferenceEditorSchemaType, ReferenceEditorSchemaType>({
    defaultValues: {
      referenceType: undefined,
      relationship: undefined,
      businessName: '',
      contactName: '',
      contactPhone: '',
      email: '',
      address: '',
    },
    mode: 'onChange',
  });

  const handleNavigateBack = () => {
    navigate(`/references/${application}/consumer`);
  };

  return (
    <PageContainer size="md">
      <DeleteDialog
        title="Delete Reference?"
        open={!!isOpen}
        // TODO: Remove the name bob jane when data exists
        description={`Are you sure you want to delete this reference ${data?.name || 'Bob Jane'} from the application?`}
        onDelete={() => {
          // perform delete here
          close();
        }}
        onClose={() => close()}
        onCancel={() => close()}
      />

      <PageHeader>
        <NavigationBack label="Back" buttonProps={{ onClick: handleNavigateBack }} />

        <PageTitle title={'Edit Reference'} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <ReferenceEditor referenceBaseType={'Accountant'} />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{ text: 'Save', onClick: methods.handleSubmit((data) => console.log(data)) }}
        secondaryAction={{ text: 'Cancel', onClick: handleNavigateBack }}
        tertiaryAction={{
          text: 'Delete',
          icon: DeleteForever,
          onClick: open,
          buttonProps: { variant: 'text', color: 'error' },
        }}
      />
    </PageContainer>
  );
};
