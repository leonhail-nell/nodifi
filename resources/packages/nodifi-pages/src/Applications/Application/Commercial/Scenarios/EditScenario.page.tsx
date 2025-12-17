import { zodResolver } from '@hookform/resolvers/zod';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import PlaylistAddCheckCircleOutlined from '@mui/icons-material/PlaylistAddCheckCircleOutlined';
import { Button } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { EnumsCommercialLendingDebtServicingMethod } from '@nodifi/types';
import {
  DeleteDialog,
  EditScenarioForm,
  EditScenarioSchemaType,
  EditScenarioSecurityDrawer,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  SetPrimaryScenarioDialog,
  UpdatePrimaryScenarioDialog,
  editScenarioSchema,
  useAvailableBorrowers,
  useAvailableScorecards,
  useCurrentUser,
  useDebtServicingRatios,
  useDeleteScenario,
  useModal,
  useNotifications,
  useScenario,
  useSetPrimaryScenario,
  useUpdateScenario,
  useValidatedParams,
} from '@nodifi/ui';
import { getServerError } from '@nodifi/utils';
import debounce from 'lodash/debounce';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router';

const EditScenario = () => {
  const { application, scenario: scenarioId } = useValidatedParams(['application', 'scenario']);
  const { data: currentUser } = useCurrentUser();
  const navigate = useNavigate();
  const [open, setOpen] = useState(false);
  const [error, setError] = useState('');
  const [security, setSecurity] =
    useState<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioSecurityData>();
  const [openSecurityDrawer] = useModal(Modal.EditScenarioSecurityDrawer);
  const [openSetPrimaryScenarioDialog, closeSetPrimaryScenarioDialog] = useModal(Modal.SetPrimaryScenarioDialog);
  const [openUpdatePrimaryScenarioDialog] = useModal(Modal.UpdatePrimaryScenarioDialog);
  const { data: scenario, isLoading: scenarioIsLoading } = useScenario(application, scenarioId, {
    useErrorBoundary: true,
  });
  const { data: availableBorrowingEntities } = useAvailableBorrowers(application, scenarioId);
  const { data: availableScorecards } = useAvailableScorecards(application);
  const { mutate: setPrimaryScenario, isPending: isSetPrimaryScenarioLoading } = useSetPrimaryScenario();

  const { mutate: updateScenario, isPending: updateScenarioLoading } = useUpdateScenario();
  const { mutate: deleteScenario } = useDeleteScenario();
  const { addNotification } = useNotifications();

  const isPrimaryScenarioAccessible = useMemo(() => currentUser?.user.features.primaryScenarios, [currentUser]);

  const [formState, setFormState] = useState<
    Pick<EditScenarioSchemaType, 'debtServicingMethod' | 'debtServicingScorecards'>
  >({
    debtServicingMethod: scenario?.debtServicingMethod ?? null,
    debtServicingScorecards:
      scenario?.debtServicingScorecards?.map(
        (scorecard: App.Calculators.FinancialScorecards.Data.Responses.ScorecardData) => scorecard.scorecardId
      ) ?? [],
  });
  const { data: debtRatios } = useDebtServicingRatios({
    application,
    scenario: scenarioId,
    data: formState,
  });

  const methods = useForm<EditScenarioSchemaType>({
    defaultValues: {
      id: '',
      name: '',
      description: '',
      securityComments: '',
      proposedCreditConditions: '',
      proposedPricing: '',
      recommendations: '',
      debtServicingMethod: null,
      debtServicingScorecards: [],
    },
    ...(scenario
      ? {
          values: {
            id: scenario.id,
            name: scenario.name,
            description: scenario.description,
            securityComments: scenario.securityComments,
            proposedCreditConditions: scenario.proposedCreditConditions,
            proposedPricing: scenario.proposedPricing,
            recommendations: scenario.recommendations,
            debtServicingMethod: scenario.hasConsolidatedGroup
              ? scenario.debtServicingMethod
              : EnumsCommercialLendingDebtServicingMethod.SelectBusinesses,
            debtServicingScorecards: scenario.debtServicingScorecards.map(
              (scorecard: App.Calculators.FinancialScorecards.Data.Responses.ScorecardData) => scorecard.scorecardId
            ),
            isPrimary: scenario.isPrimary,
          },
        }
      : null),
    mode: 'onChange',
    resolver: zodResolver(editScenarioSchema),
  });
  const { control, register, watch, handleSubmit, getValues } = methods;

  const isPrimary = useMemo(() => scenario?.isPrimary, [scenario]);

  const canSetPrimaryScenario = useMemo(() => {
    const funds = scenario?.sourcesOfAdditionalFunds ?? [];

    if (funds.length === 0) return false;

    const uniqueLenderCount = new Set(funds.map((fund) => fund.lender)).size;

    return uniqueLenderCount === 1;
  }, [scenario?.sourcesOfAdditionalFunds]);

  const handleSaveScenario = useCallback(() => {
    handleSubmit(
      (data) => {
        updateScenario(
          {
            application,
            scenario: scenarioId,
            data,
          },
          {
            onSuccess: () => navigate(paths.applications.application.commercial.scenarios.href(application)),
            onError: (errors) => {
              setError(getServerError(errors));
              openUpdatePrimaryScenarioDialog();
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [application, handleSubmit, navigate, scenarioId, updateScenario, setError, openUpdatePrimaryScenarioDialog]);

  const handleDeleteScenario = useCallback(() => {
    if (!scenario) return;

    deleteScenario(
      { application, scenario: scenarioId },
      {
        onSuccess: () => navigate(paths.applications.application.commercial.scenarios.href(application)),
        onError: () => {
          addNotification({
            title: 'Failed to delete scenario',
            severity: 'error',
          });
          setOpen(false);
        },
      }
    );
  }, [application, deleteScenario, addNotification, scenario, scenarioId, navigate]);

  const handleAddBorrowingEntity = useCallback(() => {
    updateScenario(
      {
        application,
        scenario: scenarioId,
        data: getValues(),
      },
      {
        onError: () => addNotification({ title: 'Failed to update scenario', severity: 'error' }),
      }
    );
    navigate(paths.applications.application.commercial.scenarios.scenario.create.href(application, scenarioId));
  }, [updateScenario, application, scenarioId, getValues, navigate, addNotification]);

  const handleAddEditSecurity = useCallback(
    (security?: App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioSecurityData) => {
      setSecurity(security);
      openSecurityDrawer();
    },
    [openSecurityDrawer]
  );

  const handleUpdatePrimaryScenario = useCallback(() => {
    if (!canSetPrimaryScenario) {
      setError(
        `Primary scenarios only allow for new funding or refinancing through a single lender. Any additional funds or updated facilities must also come from this sole lender if their proposed value isn't $0.`
      );

      openUpdatePrimaryScenarioDialog();
      return;
    }

    if (isPrimary) {
      handleSubmit(
        (data) => {
          updateScenario(
            {
              application,
              scenario: scenarioId,
              data,
            },
            {
              onSuccess: () => {
                setError('');
                openUpdatePrimaryScenarioDialog();
              },
              onError: (errors) => {
                setError(getServerError(errors));
                openUpdatePrimaryScenarioDialog();
              },
            }
          );
        },
        (errors) => console.error('Form errors: ', errors)
      )();

      return;
    }

    openSetPrimaryScenarioDialog();
  }, [
    openSetPrimaryScenarioDialog,
    isPrimary,
    handleSubmit,
    updateScenario,
    openUpdatePrimaryScenarioDialog,
    scenarioId,
    application,
    setError,
    canSetPrimaryScenario,
  ]);

  const handleSetPrimaryScenario = useCallback(() => {
    setPrimaryScenario(
      {
        application,
        scenario: scenarioId,
      },
      {
        onSuccess: () => {
          closeSetPrimaryScenarioDialog();
          addNotification({ title: 'Primary scenario updated', severity: 'success' });
          navigate(paths.applications.application.commercial.scenarios.href(application));
        },
        onError: (errors) => {
          closeSetPrimaryScenarioDialog();
          setError(getServerError(errors));
          openUpdatePrimaryScenarioDialog();
        },
      }
    );
  }, [
    setPrimaryScenario,
    navigate,
    closeSetPrimaryScenarioDialog,
    addNotification,
    application,
    scenarioId,
    setError,
    openUpdatePrimaryScenarioDialog,
  ]);

  const debouncedHandleSubmit = useMemo(
    () =>
      debounce(() => {
        handleSubmit(
          (values) => {
            setFormState({
              debtServicingMethod: values?.debtServicingMethod ?? null,
              debtServicingScorecards: values?.debtServicingScorecards ?? [],
            });
          },
          (errors) => console.error('Form errors: ', errors)
        )();
      }, 200),
    [handleSubmit, setFormState]
  );

  useEffect(() => {
    const formWatch = watch(() => {
      debouncedHandleSubmit();

      return;
    });

    return () => formWatch.unsubscribe();
  }, [watch, debouncedHandleSubmit]);

  const scenarioName = watch('name');

  if (scenarioIsLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size="xl" disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label={'Scenarios'}
          buttonProps={{
            onClick: () => navigate(paths.applications.application.commercial.scenarios.href(application)),
          }}
        />

        <PageTitle
          title={'Edit Scenario'}
          actions={
            isPrimaryScenarioAccessible ? (
              <Button
                variant={'contained'}
                color={'primary'}
                startIcon={<PlaylistAddCheckCircleOutlined />}
                loading={updateScenarioLoading}
                onClick={handleUpdatePrimaryScenario}
              >
                {isPrimary ? 'Update Primary Scenario' : 'Set As Primary Scenario'}
              </Button>
            ) : undefined
          }
        />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <EditScenarioForm
            control={control}
            scenario={scenario}
            register={register}
            availableBorrowingEntities={availableBorrowingEntities}
            availableScorecards={availableScorecards}
            debtRatios={debtRatios}
            onAddBorrowingEntity={handleAddBorrowingEntity}
            onEditSecurity={handleAddEditSecurity}
          />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSaveScenario,
          buttonProps: {
            loading: updateScenarioLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(paths.applications.application.commercial.scenarios.href(application)),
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

      <EditScenarioSecurityDrawer security={security} />

      <SetPrimaryScenarioDialog
        title={'Set Primary Scenario'}
        isLoading={isSetPrimaryScenarioLoading}
        onSetPrimary={handleSetPrimaryScenario}
      />

      <UpdatePrimaryScenarioDialog title={error ? 'Unable to update scenario.' : 'Scenario Updates'} error={error} />

      <DeleteDialog
        onDelete={handleDeleteScenario}
        onClose={() => setOpen(false)}
        onCancel={() => setOpen(false)}
        open={open}
        title={'Delete Scenario?'}
        description={`Are you sure you want to delete ${scenarioName || 'the Scenario'} from this application?`}
      />
    </PageContainer>
  );
};

export default EditScenario;
