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
import { Modal } from '@/constants';
import { useModal, useReference } from '@/hooks';
import { referenceEditorFormSchema } from '@/schemas';
import { TypeOfReferenceBaseTypes } from '@/types';
import { TypeOfNodifiEnumKindsReference, TypeOfNodifiEnumValuesRelationship } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Delete } from '@mui/icons-material';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const ReferencesBrokerEdit = () => {
  const { application, reference: id } = useParams();
  const { data: reference, isSuccess: isReferenceSuccess } = useReference(application, id);
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);
  const navigate = useNavigate();

  const methods = useForm<ReferenceEditor>({
    resolver: zodResolver(referenceEditorFormSchema),
    defaultValues: {
      referenceEditor: {
        referenceType: reference?.kind?.id as TypeOfNodifiEnumKindsReference,
        relationship: reference?.relationship as TypeOfNodifiEnumValuesRelationship,
        businessName: reference?.businessName,
        contactName: reference?.name,
        contactPhone: reference?.phone,
        email: reference?.email,
        address: reference?.address,
      },
    },
    ...(isReferenceSuccess && reference
      ? {
          values: {
            referenceEditor: {
              referenceType: reference?.kind?.id as TypeOfNodifiEnumKindsReference,
              relationship: reference?.relationship as TypeOfNodifiEnumValuesRelationship,
              businessName: reference?.businessName,
              contactName: reference?.name,
              contactPhone: reference?.phone,
              email: reference?.email,
              address: reference?.address,
            },
          },
        }
      : null),
    mode: 'onChange',
  });

  if (!isReferenceSuccess || !reference) {
    return <></>;
  }

  const handleBack = () => {
    navigate(`/references/${application}`);
  };

  return (
    <>
      <DeleteDialog
        title="Delete"
        open={!!isOpen}
        description={`Are you sure you want to delete the refence ${reference.name} from the application?`}
        onDelete={() => {
          // TODO: perform delete here
          close();
        }}
        onClose={() => close()}
        onCancel={() => close()}
      />

      <PageContainer size="sm">
        <PageHeader>
          <NavigationBack label="References" buttonProps={{ onClick: handleBack }} />
          <PageTitle title={`Edit ${reference.kind?.name} Reference`} />
        </PageHeader>

        <PageContent>
          <FormProvider {...methods}>
            <ReferenceEditor referenceBaseType={reference.kind?.name as TypeOfReferenceBaseTypes} />
          </FormProvider>
        </PageContent>

        <PageActions
          primaryAction={{ text: 'Save', onClick: () => undefined }}
          secondaryAction={{ text: 'Back', onClick: handleBack }}
          tertiaryAction={{
            text: 'Delete',
            onClick: open,
            buttonProps: {
              variant: 'text',
              color: 'error',
            },
            icon: Delete,
          }}
        />
      </PageContainer>
    </>
  );
};
