import {
  DeleteDialog,
  FieldWrapper,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PersonalDetailsForm,
} from '@/components';
import { Modal } from '@/constants';
import { useDeleteKeyContact, useEditKeyContact, useKeyContact, useModal } from '@/hooks';
import { AddPersonSchemaType, addPersonSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Delete } from '@mui/icons-material';
import { Stack, TextField, Typography } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const EditKeyContact = () => {
  const { application, id } = useParams();
  const navigate = useNavigate();
  const { data: keyContact, isFetching } = useKeyContact(application, id, { useErrorBoundary: true });

  const methods = useForm<AddPersonSchemaType>({
    resolver: zodResolver(addPersonSchema),
    defaultValues: {
      selectExisting: false,
      role: '',
      personId: '',
      personalDetails: {
        firstName: '',
        middleName: '',
        lastName: '',
        phone: '',
        email: '',
        address: {
          placeId: undefined,
          streetNumber: '',
          streetName: '',
          streetType: '',
          suburb: '',
          state: '',
          postcode: '',
          fullAddress: undefined,
        },
      },
    },
    ...(keyContact
      ? {
          values: keyContact,
        }
      : null),
    mode: 'onChange',
  });
  const {
    formState: { errors },
    watch,
    register,
    handleSubmit,
  } = methods;
  const [setOpen, setClose, isOpen] = useModal(Modal.KeyContactDeleteDialog);

  const fullName = keyContact?.fullName ?? watch('personalDetails.firstName');

  const editKeyContact = useEditKeyContact(application);
  const deleteKeyContact = useDeleteKeyContact(application);

  const handleBack = useCallback(() => navigate('../../../../enquiry', { relative: 'path' }), [navigate]);

  const handleDelete = useCallback(() => {
    deleteKeyContact.mutate(keyContact?.personId, {
      onSuccess: () => {
        setClose();
        handleBack();
      },
    });
  }, [setClose, deleteKeyContact, keyContact, handleBack]);

  const handleUpdate = useCallback(() => {
    handleSubmit((keyContact: AddPersonSchemaType) => {
      editKeyContact.mutate(keyContact, {
        onSuccess: () => {
          handleBack();
        },
      });
    })();
  }, [editKeyContact, handleSubmit, handleBack]);

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label={'Enquiry'} onClick={handleBack} />
        <PageTitle title={'Edit Key Contact'} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <Stack spacing={2}>
            <Typography variant={'h4'}>Personal Details</Typography>
            <PersonalDetailsForm />
            <FieldWrapper
              fieldId={'role'}
              label={'Role'}
              error={!!errors?.role}
              errorMessage={errors?.role?.message}
              renderField={(error) => <TextField id={'role'} {...register('role')} error={error} />}
            />
          </Stack>
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleUpdate,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: handleBack,
        }}
        tertiaryAction={{
          text: 'Delete Contact',
          onClick: setOpen,
          buttonProps: {
            variant: 'text',
            color: 'error',
          },
          icon: Delete,
        }}
      />

      <DeleteDialog
        title={'Delete Key Contact'}
        onCancel={setClose}
        onClose={setClose}
        onDelete={handleDelete}
        open={isOpen}
      >
        <Stack spacing={4}>
          <Typography>Are you sure you want to delete the key contact {fullName}?</Typography>
          <Typography color={'text.secondary'}>
            <strong>Please Note. </strong> The contact will not be deleted from discovery if they are listed under a
            business entity.
          </Typography>
        </Stack>
      </DeleteDialog>
    </PageContainer>
  );
};
