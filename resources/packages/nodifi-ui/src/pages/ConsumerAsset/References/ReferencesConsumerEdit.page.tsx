import DeleteForever from '@mui/icons-material/DeleteForever';
import { NodifiEnumKindsReference } from '@nodifi/types';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  DeleteDialog,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ReferenceEditor,
} from '../../../components';
import { Modal } from '../../../constants';
import { useModal, useReference } from '../../../hooks';
import { ReferenceEditorSchemaType } from '../../../schemas';

export const ReferencesConsumerEdit = () => {
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);
  const navigate = useNavigate();
  const { application, reference } = useParams();

  const { data } = useReference(reference || '');

  const methods = useForm<ReferenceEditorSchemaType, ReferenceEditorSchemaType>({
    defaultValues: {
      kindId: undefined,
      relationship: undefined,
      businessName: '',
      name: '',
      phone: '',
      email: '',
      address: {
        placeId: '',
        streetNumber: '',
        streetName: '',
        streetType: '',
        suburb: '',
        state: '',
        postcode: '',
        fullAddress: '',
      },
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
          <ReferenceEditor referenceBaseType={NodifiEnumKindsReference.Accountant} />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: methods.handleSubmit(
            (data) => console.log(data),
            (errors) => console.error('Form errors: ', errors)
          ),
        }}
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
export default ReferencesConsumerEdit;
