import { zodResolver } from '@hookform/resolvers/zod';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import { Autocomplete, Stack, TextField } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { Controller, FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { BaseDrawerSizes, Modal } from '../../../../constants';
import {
  useAvailableSecuritiesOwners,
  useCreateScenarioSecurity,
  useDeleteScenarioSecurity,
  useModal,
  useUpdateScenarioSecurity,
} from '../../../../hooks';
import { useNotifications } from '../../../../providers';
import { EditScenarioSecuritySchemaType, commercialScenarioSecuritySchema } from '../../../../schemas';
import { BaseDrawer } from '../../../common/BaseDrawer/BaseDrawer.component';
import { DeleteDialog } from '../../../common/DeleteDialog.component';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';

interface EditScenarioSecurityDrawerProps {
  security?: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioSecurityData;
  onCreate?: (security: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioSecurityData) => void;
}

export const EditScenarioSecurityDrawer = ({ security, onCreate }: EditScenarioSecurityDrawerProps) => {
  const [, close, isOpen] = useModal(Modal.EditScenarioSecurityDrawer);
  const [openDeleteDialog, closeDeleteDialog, isDeleteDialogOpen] = useModal(Modal.DeleteDialog);
  const { application, scenario } = useParams();

  const methods = useForm<EditScenarioSecuritySchemaType>({
    defaultValues: {
      description: '',
      owners: [],
      comments: '',
    },
    mode: 'onBlur',
    values: {
      comments: security?.comments ?? '',
      owners: [...(security?.businesses ?? []), ...(security?.people ?? [])],
      description: security?.description ?? '',
    },
    resolver: zodResolver(commercialScenarioSecuritySchema),
  });

  const {
    control,
    register,
    handleSubmit,
    reset,
    formState: { errors },
  } = methods;

  const { data: availableSecuritiesOwners } = useAvailableSecuritiesOwners(application, scenario);
  const { mutate: createScenarioSecurity } = useCreateScenarioSecurity();
  const { mutate: updateScenarioSecurity } = useUpdateScenarioSecurity();
  const { mutate: deleteScenarioSecurity } = useDeleteScenarioSecurity();

  const { addNotification } = useNotifications();

  const ownerOptions = useMemo(
    () => [...(availableSecuritiesOwners?.businesses ?? []), ...(availableSecuritiesOwners?.people ?? [])],
    [availableSecuritiesOwners]
  );

  const handleCloseDrawer = useCallback(() => {
    reset();
    close();
  }, [reset, close]);

  const ownerBusinesses = useCallback(
    (owners: string[]) =>
      availableSecuritiesOwners?.businesses.filter((b) => owners.includes(b.id)).map((b) => b.id) ?? [],
    [availableSecuritiesOwners?.businesses]
  );

  const ownerPeople = useCallback(
    (owners: string[]) => availableSecuritiesOwners?.people.filter((p) => owners.includes(p.id)).map((p) => p.id) ?? [],
    [availableSecuritiesOwners?.people]
  );

  const handleCreateScenarioSecurity = useCallback(() => {
    handleSubmit(
      (data) => {
        createScenarioSecurity(
          {
            application,
            scenario,
            data: {
              description: data.description,
              comments: data.comments,
              businesses: ownerBusinesses(data.owners),
              people: ownerPeople(data.owners),
            },
          },
          {
            onSuccess: (security) => {
              handleCloseDrawer();
              onCreate?.(security);
            },
            onError: () =>
              addNotification({
                title: 'Failed to create security',
                severity: 'error',
              }),
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [
    application,
    scenario,
    createScenarioSecurity,
    handleSubmit,
    handleCloseDrawer,
    addNotification,
    onCreate,
    ownerBusinesses,
    ownerPeople,
  ]);

  const handleUpdateScenarioSecurity = useCallback(() => {
    handleSubmit(
      (data) => {
        updateScenarioSecurity(
          {
            application,
            scenario,
            security: security?.id,
            data: {
              description: data.description,
              comments: data.comments,
              businesses: ownerBusinesses(data.owners),
              people: ownerPeople(data.owners),
            },
          },
          {
            onSuccess: () => {
              handleCloseDrawer();
            },
            onError: () =>
              addNotification({
                title: 'Failed to update security',
                severity: 'error',
              }),
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [
    application,
    scenario,
    updateScenarioSecurity,
    security?.id,
    handleSubmit,
    handleCloseDrawer,
    addNotification,
    ownerBusinesses,
    ownerPeople,
  ]);

  const handleDeleteScenarioSecurity = useCallback(() => {
    deleteScenarioSecurity(
      { application, scenario, security: security?.id },
      {
        onSuccess: () => close(),
        onError: () => {
          addNotification({
            title: 'Failed to delete security',
            severity: 'error',
          });
          close();
        },
      }
    );
  }, [application, deleteScenarioSecurity, security?.id, addNotification, scenario, close]);

  return (
    <BaseDrawer
      data-testid="save-security-drawer"
      open={isOpen}
      title={`${security?.id ? 'Edit' : 'Add'} Security`}
      onClose={handleCloseDrawer}
      primaryAction={{
        text: 'Save',
        onClick: security?.id ? handleUpdateScenarioSecurity : handleCreateScenarioSecurity,
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleCloseDrawer,
        buttonProps: {
          variant: 'light',
        },
      }}
      tertiaryAction={
        security?.id
          ? {
              text: 'Delete',
              onClick: openDeleteDialog,
              buttonProps: {
                variant: 'contained',
                color: 'error',
              },
              icon: DeleteOutlined,
            }
          : undefined
      }
      size={BaseDrawerSizes.lg}
    >
      <Stack spacing={2}>
        <FormProvider {...methods}>
          <FieldWrapper
            fieldId={'description'}
            label={'Description'}
            error={!!errors.description}
            errorMessage={errors.description?.message}
            renderField={(error) => <TextField error={error} id={'description'} {...register('description')} />}
          />

          <FieldWrapper
            fieldId={'owners'}
            label={'Owner'}
            error={!!errors.owners}
            errorMessage={errors.owners?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'owners'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    data-testid="owners-autocomplete"
                    id={'owners'}
                    multiple
                    onChange={(_, data) => {
                      onChange(data.map((value) => value.id));
                    }}
                    getOptionKey={(option) => option.id}
                    getOptionLabel={(option) => option.name}
                    value={ownerOptions.filter((o) => value.includes(o.id)) ?? null}
                    isOptionEqualToValue={(option, value) => option === value}
                    options={ownerOptions}
                    renderInput={(params) => (
                      <TextField {...params} error={error} {...field} inputRef={ref} placeholder={''} />
                    )}
                  />
                )}
              />
            )}
          />

          <FieldWrapper
            fieldId={'comments'}
            label={'Comments'}
            error={!!errors.comments}
            errorMessage={errors.comments?.message}
            renderField={(error) => (
              <TextField multiline id={'comments'} {...register('comments')} error={error} rows={4} />
            )}
          />
        </FormProvider>

        <DeleteDialog
          open={isDeleteDialogOpen}
          title={'Delete Security?'}
          description="Are you sure you want to delete this security?"
          onDelete={() => {
            handleDeleteScenarioSecurity();
            closeDeleteDialog();
          }}
          onClose={closeDeleteDialog}
          onCancel={closeDeleteDialog}
        />
      </Stack>
    </BaseDrawer>
  );
};
