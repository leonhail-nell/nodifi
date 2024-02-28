import {
  DeleteDialog,
  FieldWrapper,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PersonAddSchemaType,
  PersonalDetails,
  personAddSchema,
} from '@/components';
import { Modal } from '@/constants';
import { useDeleteKeyContact, useKeyContact, useModal } from '@/hooks';
import { zodResolver } from '@hookform/resolvers/zod';
import { Delete } from '@mui/icons-material';
import { Stack, TextField, Typography } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const KeyContactEdit = () => {
  const { application, id } = useParams();
  const navigate = useNavigate();
  const { data: keyContact, isSuccess: isKeyContactSuccess } = useKeyContact(application, id);

  const methods = useForm<PersonAddSchemaType>({
    resolver: zodResolver(personAddSchema),
    defaultValues: {
      personalDetails: {
        id: keyContact?.key,
        firstName: keyContact?.title || undefined,
        middleName: undefined,
        lastName: undefined,
        contactNumber: keyContact?.primaryDetail || undefined,
        email: keyContact?.secondaryDetail || undefined,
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
      role: keyContact?.kind?.name,
      selectExisting: false,
    },
    ...(isKeyContactSuccess && keyContact
      ? {
          values: {
            personalDetails: {
              id: keyContact?.key,
              firstName: keyContact?.title || '',
              middleName: '',
              lastName: '',
              contactNumber: keyContact?.primaryDetail || '',
              email: keyContact?.secondaryDetail || '',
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
            selectExisting: false,
            role: keyContact?.kind?.name || '',
          },
        }
      : null),
    mode: 'onChange',
  });
  const {
    formState: { errors },
    watch,
    register,
  } = methods;
  const [setOpen, setClose, isOpen] = useModal(Modal.KeyContactDeleteDialog);

  const firstName = watch('personalDetails.firstName');

  const deleteKeyContact = useDeleteKeyContact(application);

  const handleBack = useCallback(() => navigate(`/application/${application}/enquiry`), [application, navigate]);

  const handleDelete = useCallback(() => {
    deleteKeyContact.mutate(keyContact?.key);
    setClose();
    handleBack();
  }, [setClose, deleteKeyContact, keyContact, handleBack]);

  return (
    <PageContainer>
      <PageHeader>
        <NavigationBack label={'Enquiry'} onClick={handleBack} />
        <PageTitle title={'Edit Key Contact'} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <Stack spacing={2}>
            <Typography variant={'h4'}>Personal Details</Typography>
            <PersonalDetails />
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
          onClick: handleBack,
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
          <Typography>Are you sure you want to delete the key contact {firstName}?</Typography>
          <Typography color={'text.secondary'}>
            <strong>Please Note. </strong> The contact will not be deleted from discovery if they are listed under a
            business entity.
          </Typography>
        </Stack>
      </DeleteDialog>
    </PageContainer>
  );
};
