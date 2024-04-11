import {
  DeleteDialog,
  EditScenarioEntity as EditScenarioEntityBlock,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import {
  EditScenarioEntitySchemaType,
  editScenarioEntitySchema,
} from '@/components/Blocks/CommercialLending/Scenarios/EditScenarioEntity.schema';
import { useDeleteScenarioEntity, useScenarioEntity, useUpdateScenarioEntity } from '@/hooks';
import { useNotifications } from '@/providers';
import { zodResolver } from '@hookform/resolvers/zod';
import { DeleteOutlined } from '@mui/icons-material';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const EditScenarioEntity = () => {
  const { application, scenario, entity } = useParams();
  const scenarioEntity = useScenarioEntity(application, scenario, entity);
  const [open, setOpen] = useState(false);
  const isExistingEntity = !!entity;
  const deleteScenarioEntity = useDeleteScenarioEntity();
  const updateScenarioEntity = useUpdateScenarioEntity();
  const navigate = useNavigate();
  const notification = useNotifications();

  const methods = useForm<EditScenarioEntitySchemaType>({
    resolver: zodResolver(editScenarioEntitySchema),
    mode: 'onChange',
    defaultValues: {
      name: '',
      facilities: [
        {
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
    ...(scenarioEntity
      ? {
          values: scenarioEntity.data,
        }
      : null),
  });
  const { handleSubmit, watch } = methods;

  const scenarioEntityBusinessName = watch('name');

  const handleSaveScenarioEntity = useCallback(() => {
    handleSubmit(
      (data) =>
        updateScenarioEntity.mutate(
          { application, scenario, entity, data },
          {
            onSuccess: () => navigate('../'),
            onError: () => {
              notification.addNotification({
                title: 'Failed to update scenario entity',
                severity: 'error',
              });
            },
          }
        ),
      // TODO: Remove after integration
      (errors) => console.log(errors)
    )();
  }, [application, entity, handleSubmit, navigate, notification, scenario, updateScenarioEntity]);

  const handleDeleteScenarioEntity = useCallback(() => {
    deleteScenarioEntity.mutate(
      { application, scenario, entity },
      {
        onSuccess: () => setOpen(false),
        onError: () => {
          notification.addNotification({
            title: 'Failed to delete scenario entity',
            severity: 'error',
          });
          setOpen(false);
        },
      }
    );
  }, [application, deleteScenarioEntity, entity, notification, scenario]);

  const businessName = isExistingEntity ? scenarioEntityBusinessName : '';

  return (
    <PageContainer size="xl" disableGutters={false}>
      <PageHeader>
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
