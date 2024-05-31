import {
  DeleteDialog,
  EditScenarioEntity as EditScenarioEntityBlock,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '@/components';
import { useCreateScenarioEntity, useDeleteScenarioEntity, useScenarioEntity, useUpdateScenarioEntity } from '@/hooks';
import { useNotifications } from '@/providers';
import { EditScenarioEntitySchemaType, editScenarioEntitySchema } from '@/schemas';
import { createId } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { DeleteOutlined } from '@mui/icons-material';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const EditScenarioEntity = () => {
  const { application, scenario, entity } = useParams();
  const [open, setOpen] = useState(false);
  const notification = useNotifications();
  const navigate = useNavigate();
  const scenarioEntity = useScenarioEntity(application, scenario, entity, { useErrorBoundary: true });
  const deleteScenarioEntity = useDeleteScenarioEntity();
  const updateScenarioEntity = useUpdateScenarioEntity();
  const createScenarioEntity = useCreateScenarioEntity();
  const isExistingEntity = !!entity;

  const methods = useForm<EditScenarioEntitySchemaType>({
    resolver: zodResolver(editScenarioEntitySchema),
    mode: 'onChange',
    defaultValues: {
      businessId: '',
      name: '',
      facilities: [
        {
          key: createId(),
          product: '',
          lender: null,
          existingLoan: '',
          existingRepayment: '',
          proposedLoan: '',
          proposedRepayment: '',
          securedBy: [],
        },
      ],
      securities: [],
    },
    ...(scenarioEntity && {
      values: scenarioEntity.data,
    }),
  });
  const { handleSubmit, watch } = methods;

  const scenarioEntityBusinessName = watch('name');

  const handleCreateScenarioEntity = useCallback(
    (data: EditScenarioEntitySchemaType) => {
      createScenarioEntity.mutate(
        { application, scenario, data },
        {
          onSuccess: () => navigate('../'),
          onError: () => {
            notification.addNotification({
              title: 'Failed to update scenario entity',
              severity: 'error',
            });
          },
        }
      );
    },
    [application, navigate, notification, scenario, createScenarioEntity]
  );

  const handleUpdateScenario = useCallback(
    (data: EditScenarioEntitySchemaType) => {
      updateScenarioEntity.mutate(
        { application, scenario, entity, data },
        {
          onSuccess: () => navigate('../'),
          onError: () => {
            notification.addNotification({
              title: 'Failed to create scenario entity',
              severity: 'error',
            });
          },
        }
      );
    },
    [application, entity, navigate, notification, scenario, updateScenarioEntity]
  );

  const handleSaveScenarioEntity = useCallback(() => {
    handleSubmit(
      (data) => (isExistingEntity ? handleUpdateScenario(data) : handleCreateScenarioEntity(data)),
      // TODO: Remove after integration
      (errors) => console.log(errors)
    )();
  }, [handleCreateScenarioEntity, handleSubmit, handleUpdateScenario, isExistingEntity]);

  const handleDeleteScenarioEntity = useCallback(() => {
    deleteScenarioEntity.mutate(
      { application, scenario, entity },
      {
        onSuccess: () => navigate('../'),
        onError: () => {
          notification.addNotification({
            title: 'Failed to delete scenario entity',
            severity: 'error',
          });
          setOpen(false);
        },
      }
    );
  }, [application, deleteScenarioEntity, entity, navigate, notification, scenario]);

  const businessName = isExistingEntity ? scenarioEntityBusinessName : '';

  if (scenarioEntity.isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size="xl" disableGutters={false}>
      <PageHeader>
        <NavigationBack label={'Back'} onClick={() => navigate('../')} />

        <PageTitle title={'Business Lending Facilities'} subtitle={businessName} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <EditScenarioEntityBlock isExisting={isExistingEntity} />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSaveScenarioEntity,
          buttonProps: {
            loading: false,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate('../'),
        }}
        tertiaryAction={{
          text: 'Delete',
          icon: DeleteOutlined,
          buttonProps: {
            variant: 'text',
            color: 'error',
          },
          onClick: () => setOpen(true),
        }}
      />

      <DeleteDialog
        onDelete={() => handleDeleteScenarioEntity()}
        onClose={() => setOpen(false)}
        onCancel={() => setOpen(false)}
        open={open}
        title={'Delete Business Lending Facilities?'}
        description={`Are you sure you want to delete the business lending facilities from this scenario?`}
      />
    </PageContainer>
  );
};
