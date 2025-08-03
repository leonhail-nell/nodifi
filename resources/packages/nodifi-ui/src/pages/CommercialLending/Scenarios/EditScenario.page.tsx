import { zodResolver } from '@hookform/resolvers/zod';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import PlaylistAddCheckCircleOutlined from '@mui/icons-material/PlaylistAddCheckCircleOutlined';
import { Button, Stack, TextField } from '@mui/material';
import { EnumsCommercialLendingDebtServicingMethod } from '@nodifi/types';
import debounce from 'lodash/debounce';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { Controller, FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  BorrowingEntities,
  CommentaryFields,
  DebtServicingRatios,
  DeleteDialog,
  EditScenarioSecurityDrawer,
  FieldWrapper,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  SecuritiesTable,
  SetPrimaryScenarioDialog,
  TextEditorField,
  UpdatePrimaryScenarioDialog,
  UseOfFundsTable,
} from '../../../components';
import { Modal } from '../../../constants';
import {
  useAvailableScorecards,
  useCurrentUser,
  useDebtServicingRatios,
  useDeleteScenario,
  useModal,
  useScenario,
  useSetPrimaryScenario,
  useUpdateScenario,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { EditScenarioSchemaType, editScenarioSchema } from '../../../schemas';
import { getServerError } from '../../../utils';

export const EditScenario = () => {
  const { application, scenario: scenarioId } = useParams();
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
  const { data: availableScorecards } = useAvailableScorecards(application, scenarioId);
  const { mutate: setPrimaryScenario, isPending: isSetPrimaryScenarioLoading } = useSetPrimaryScenario();

  const { mutate: updateScenario, isPending: updateScenarioLoading } = useUpdateScenario();
  const { mutate: deleteScenario } = useDeleteScenario();
  const { addNotification } = useNotifications();

  const isPrimaryScenarioAccessible = useMemo(() => currentUser?.user.features.primaryScenarios, [currentUser]);

  const [formState, setFormState] = useState<
    Pick<EditScenarioSchemaType, 'debtServicingMethod' | 'debtServicingBusinesses'>
  >({
    debtServicingMethod: scenario?.debtServicingMethod ?? null,
    debtServicingBusinesses: scenario?.debtServicingBusinesses?.map((business) => business.id) ?? [],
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
      debtServicingBusinesses: [],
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
            debtServicingBusinesses: scenario.debtServicingBusinesses.map((business) => business.id),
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
            onSuccess: () => navigate('../'),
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
        onSuccess: () => navigate('../'),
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
    navigate(`./create`);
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
          navigate('../');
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
              debtServicingBusinesses: values?.debtServicingBusinesses ?? [],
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
    <PageContainer size="lg" disableGutters={false}>
      <PageHeader>
        <NavigationBack label={'Scenarios'} buttonProps={{ onClick: () => navigate('../') }} />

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
          <Stack spacing={2}>
            <FieldWrapper
              fieldId={'scenarioName'}
              label={'Scenario Name'}
              renderField={() => <TextField id={'scenarioName'} {...register('name')} />}
            />

            <FieldWrapper
              fieldId={'scenarioDescription'}
              label={'Scenario Description'}
              renderField={(error) => (
                <Controller
                  control={control}
                  name={'description'}
                  render={({ field }) => (
                    <TextEditorField
                      {...field}
                      error={error}
                      editable={true}
                      sx={(theme) => ({
                        minHeight: theme.spacing(25),
                      })}
                    />
                  )}
                />
              )}
            />

            <BorrowingEntities
              borrowingEntities={scenario?.entities}
              totalExistingAmountFinanced={scenario?.totalExistingAmountFinanced}
              totalExistingMonthlyRepayment={scenario?.totalExistingMonthlyRepayment}
              totalProposedAmountFinanced={scenario?.totalProposedAmountFinanced}
              totalProposedMonthlyRepayment={scenario?.totalProposedMonthlyRepayment}
              totalFacilityCount={scenario?.totalFacilityCount}
              addBorrowingEntityButtonProps={{
                onClick: handleAddBorrowingEntity,
              }}
              onClickBorrowingEntity={(entity) => {
                navigate(`./${entity.id}`);
              }}
            />

            <UseOfFundsTable
              totalAdditionalFunds={scenario?.totalAdditionalFunds}
              totalAmountFinanced={scenario?.totalAmountFinanced}
              sourcesOfAdditionalFunds={scenario?.sourcesOfAdditionalFunds}
            />

            <SecuritiesTable securities={scenario?.securities} onClickAddEditSecurity={handleAddEditSecurity} />

            <DebtServicingRatios
              debtRatios={debtRatios}
              scorecards={availableScorecards}
              hasConsolidatedGroup={scenario?.hasConsolidatedGroup}
              hasSummarisedFinancials={scenario?.hasSummarisedFinancials}
            />

            <CommentaryFields />
          </Stack>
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
