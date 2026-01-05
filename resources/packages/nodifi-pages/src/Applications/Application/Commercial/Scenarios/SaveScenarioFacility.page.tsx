import { zodResolver } from '@hookform/resolvers/zod';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import Settings from '@mui/icons-material/Settings';
import { t } from '@nodifi/i18n';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  EnumsCommercialLendingFacilityType,
  EnumsCommercialLendingRepaymentType,
  TypeOfEnumsCommercialLendingFacilityType,
} from '@nodifi/types';
import {
  ActionButtons,
  DeleteDialog,
  FacilityForm,
  FacilitySetupDrawer,
  FacilityTypeForm,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleActionButtons,
  SaveScenarioFacilitySchemaType,
  saveScenarioFacilitySchema,
  useCommercialLenders,
  useCreateScenarioFacility,
  useDebounce,
  useDeleteScenarioFacility,
  useModal,
  useNotifications,
  useScenario,
  useScenarioEntity,
  useScenarioFacility,
  useUpdateScenarioFacility,
} from '@nodifi/ui';
import { ScenarioFacilityCalculationsParams } from '@nodifi/ui/src/hooks/CommercialLending/Scenarios/useScenarioFacilityCalculations';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const SaveScenarioFacility = () => {
  const {
    application: applicationId,
    scenario: scenarioId,
    entity: scenarioEntityId,
    facility: scenarioFacilityId,
  } = useParams();

  const { data: lenders, isLoading: isLoadingLenders } = useCommercialLenders();
  const { data: scenario } = useScenario(applicationId, scenarioId, { throwOnError: true });
  const { data: scenarioEntity } = useScenarioEntity(applicationId, scenarioId, scenarioEntityId, {
    throwOnError: true,
  });
  const { data: scenarioFacility } = useScenarioFacility(
    applicationId,
    scenarioId,
    scenarioEntityId,
    scenarioFacilityId,
    {
      throwOnError: true,
    }
  );

  const { mutate: createFacility, isPending: isCreating } = useCreateScenarioFacility();
  const { mutate: updateFacility, isPending: isUpdating } = useUpdateScenarioFacility();
  const { mutate: deleteFacility, isPending: isDeleting } = useDeleteScenarioFacility();

  const [open, close, isOpen] = useModal(Modal.CommercialScenarioFacilityDeleteDialog);
  const [openFacilitySetup] = useModal(Modal.FacilitySetupDrawer);

  const backRoute = useMemo(
    () =>
      scenarioFacilityId
        ? paths.applications.application.commercial.scenarios.scenario.href(applicationId, scenarioId)
        : paths.applications.application.commercial.scenarios.scenario.entity.href(
            applicationId,
            scenarioId,
            scenarioEntityId
          ),
    [scenarioFacilityId, scenarioId, scenarioEntityId, applicationId]
  );

  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const methods = useForm<SaveScenarioFacilitySchemaType>({
    resolver: zodResolver(saveScenarioFacilitySchema),
    defaultValues: {
      securities: [],
      existing: {
        hasManualRepaymentsCalculation: false,
      },
      proposed: {
        hasManualRepaymentsCalculation: false,
      },
    },
    ...(scenarioFacility ? { values: scenarioFacility } : {}),
  });

  const type = methods.watch('type');

  const [input, setInput] = useState<ScenarioFacilityCalculationsParams['data']>(
    scenarioFacility
      ? {
          type: scenarioFacility.type,
          existing: {
            amountFinanced: scenarioFacility?.existing?.amountFinanced ?? '0',
            term: scenarioFacility?.existing?.term ?? 0,
            repaymentType:
              scenarioFacility?.existing?.repaymentType ?? EnumsCommercialLendingRepaymentType.PrincipalAndInterest,
            interestRate: scenarioFacility?.existing?.interestRate ?? '0',
            interestRateBuffer: scenarioFacility?.existing?.interestRateBuffer ?? '0',
          },
          proposed: {
            amountFinanced: scenarioFacility?.proposed?.amountFinanced ?? '0',
            term: scenarioFacility?.proposed?.term ?? 0,
            repaymentType:
              scenarioFacility?.proposed?.repaymentType ?? EnumsCommercialLendingRepaymentType.PrincipalAndInterest,
            interestRate: scenarioFacility?.proposed?.interestRate ?? '0',
            interestRateBuffer: scenarioFacility?.proposed?.interestRateBuffer ?? '0',
          },
        }
      : undefined
  );

  const debouncedInput = useDebounce(input, 600);

  const handleCreate = useCallback(() => {
    if (!applicationId || !scenarioId || !scenarioEntityId) {
      addNotification({
        description: 'Failed to save facility as the borrowing entity was not found.',
        severity: 'error',
      });

      return;
    }

    methods.handleSubmit(
      (data) => {
        createFacility(
          {
            application: applicationId,
            scenario: scenarioId,
            scenarioEntity: scenarioEntityId,
            data,
          },
          {
            onSuccess: () => navigate(backRoute),
            onError: () =>
              addNotification({
                description: 'Failed to save facility.',
                severity: 'error',
              }),
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [createFacility, applicationId, scenarioId, scenarioEntityId, methods, backRoute, addNotification, navigate]);

  const handleUpdate = useCallback(() => {
    if (!applicationId || !scenarioId || !scenarioEntityId || !scenarioFacilityId) {
      addNotification({
        description: 'Failed to save facility as the facility was not found.',
        severity: 'error',
      });

      return;
    }

    methods.handleSubmit(
      (data) => {
        updateFacility(
          {
            application: applicationId,
            scenario: scenarioId,
            scenarioEntity: scenarioEntityId,
            scenarioFacility: scenarioFacilityId,
            data,
          },
          {
            onSuccess: () => navigate(backRoute),
            onError: () =>
              addNotification({
                description: 'Failed to save facility.',
                severity: 'error',
              }),
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [
    updateFacility,
    applicationId,
    scenarioId,
    scenarioEntityId,
    methods,
    backRoute,
    navigate,
    scenarioFacilityId,
    addNotification,
  ]);

  const handleSave = useCallback(
    () => (scenarioFacilityId ? handleUpdate() : handleCreate()),
    [scenarioFacilityId, handleUpdate, handleCreate]
  );

  const handleDelete = useCallback(() => {
    if (!applicationId || !scenarioId || !scenarioEntityId || !scenarioFacilityId) {
      addNotification({
        description: 'Failed to save facility as the facility was not found.',
        severity: 'error',
      });
      return;
    }

    deleteFacility(
      {
        application: applicationId,
        scenario: scenarioId,
        entity: scenarioEntityId,
        facility: scenarioFacilityId,
      },
      {
        onSuccess: () => navigate(backRoute),
        onError: () => addNotification({ title: 'Failed to delete income', severity: 'error' }),
      }
    );
  }, [
    applicationId,
    scenarioId,
    scenarioEntityId,
    scenarioFacilityId,
    backRoute,
    navigate,
    addNotification,
    deleteFacility,
  ]);

  const handleChangeType = useCallback(
    (type: TypeOfEnumsCommercialLendingFacilityType) => methods.setValue('type', type),
    [methods]
  );

  const pageActions = useMemo((): ActionButtons[] => {
    return type
      ? [
          {
            label: 'Setup',
            onClick: openFacilitySetup,
            startIcon: Settings,
            variant: 'light',
          },
        ]
      : [];
  }, [openFacilitySetup, type]);

  useEffect(() => {
    const { unsubscribe } = methods.watch((values) => {
      setInput({
        type: values.type ?? EnumsCommercialLendingFacilityType.Existing,
        existing: {
          amountFinanced: values.existing?.amountFinanced || '0',
          term: values.existing?.term ?? 0,
          repaymentType: values.existing?.repaymentType ?? EnumsCommercialLendingRepaymentType.PrincipalAndInterest,
          interestRate: values.existing?.interestRate || '0',
          interestRateBuffer: values.existing?.interestRateBuffer || '0',
        },
        proposed: {
          amountFinanced: values.proposed?.amountFinanced || '0',
          term: values.proposed?.term ?? 0,
          repaymentType: values.proposed?.repaymentType ?? EnumsCommercialLendingRepaymentType.PrincipalAndInterest,
          interestRate: values.proposed?.interestRate || '0',
          interestRateBuffer: values.proposed?.interestRateBuffer || '0',
        },
      });
    });
    return () => unsubscribe();
  }, [methods, setInput]);

  if (!scenario || !scenarioEntity || isLoadingLenders || (scenarioFacilityId && !type)) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={type ? 'xl' : 'xs'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack to={backRoute} label="Back" />}
          title={type ? t(type, { ns: 'commercialScenarioFacilityTypes' }) : 'Add Facility'}
          subtitle={scenarioEntity?.borrower.name}
          endAdornment={<PageTitleActionButtons actions={pageActions} />}
        />
      </PageHeader>

      <PageContent pb={0}>
        <FormProvider {...methods}>
          {type ? (
            <FacilityForm input={debouncedInput} scenario={scenario} lenders={lenders ?? []} />
          ) : (
            <FacilityTypeForm />
          )}
        </FormProvider>
      </PageContent>

      {type && (
        <PageActions
          primaryAction={{
            text: 'Save',
            onClick: () => {
              handleSave();
            },
            buttonProps: {
              loading: isCreating || isUpdating,
            },
          }}
          secondaryAction={{
            text: 'Cancel',
            onClick: () => navigate(backRoute),
          }}
          tertiaryAction={
            scenarioFacilityId
              ? {
                  text: 'Delete',
                  onClick: open,
                  buttonProps: {
                    variant: 'text',
                    color: 'error',
                    startIcon: <DeleteOutlined />,
                  },
                }
              : undefined
          }
        />
      )}

      <DeleteDialog
        onDelete={handleDelete}
        onClose={close}
        onCancel={close}
        open={isOpen}
        title={'Delete Facility?'}
        isLoading={isDeleting}
        description={`Are you sure you want to delete this facility?`}
      />

      <FacilitySetupDrawer onSave={handleChangeType} facilityType={type} />
    </PageContainer>
  );
};

export default SaveScenarioFacility;
