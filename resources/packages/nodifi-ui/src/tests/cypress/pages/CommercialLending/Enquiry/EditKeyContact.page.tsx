import { zodResolver } from '@hookform/resolvers/zod';
import Delete from '@mui/icons-material/Delete';
import { Stack, TextField, Typography } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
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
} from '../../../../../components';
import { Modal } from '../../../../../constants';
import { useDeleteKeyContact, useEditKeyContact, useKeyContact, useModal } from '../../../../../hooks';
import { useNotifications } from '../../../../../providers';
import { AddPersonSchemaType, addPersonSchema } from '../../../../../schemas';

export const EditKeyContact = () => {
  const { application, id } = useParams();
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { data: keyContact, isLoading } = useKeyContact(application, id, { useErrorBoundary: true });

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

  const { mutate: editKeyContact, isLoading: editKeyContactIsLoading } = useEditKeyContact();
  const deleteKeyContact = useDeleteKeyContact();

  const handleBack = useCallback(() => navigate('../../../../../../enquiry', { relative: 'path' }), [navigate]);

  const handleDelete = useCallback(() => {
    if (!keyContact?.personId || !application) {
      return addNotification({
        title: 'Application Id or Key Contact Id not found',
        severity: 'error',
      });
    }

    deleteKeyContact.mutate(
      { id: keyContact?.personId, application },
      {
        onSuccess: () => {
          setClose();
          handleBack();
        },
      }
    );
  }, [keyContact?.personId, application, deleteKeyContact, addNotification, setClose, handleBack]);

  const handleUpdate = useCallback(() => {
    if (!application) {
      return addNotification({
        title: 'Application Id not found',
        severity: 'error',
      });
    }

    handleSubmit(
      (data: AddPersonSchemaType) => {
        editKeyContact(
          { application, ...data },
          {
            onSuccess: () => {
              handleBack();
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [application, handleSubmit, addNotification, editKeyContact, handleBack]);

  if (isLoading) {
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
          buttonProps: {
            loading: editKeyContactIsLoading,
          },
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
