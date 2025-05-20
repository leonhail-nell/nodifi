import { zodResolver } from '@hookform/resolvers/zod';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import { Stack, TextField } from '@mui/material';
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
  TextEditorField,
  UseOfFundsTable,
} from '../../../components';
import { Modal } from '../../../constants';
import {
  useAvailableScorecards,
  useDebtServicingRatios,
  useDeleteScenario,
  useModal,
  useScenario,
  useUpdateScenario,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { EditScenarioSchemaType, editScenarioSchema } from '../../../schemas';

export const EditScenario = () => {
  const { application, scenario: scenarioId } = useParams();
  const navigate = useNavigate();
  const [open, setOpen] = useState(false);
  const [security, setSecurity] =
    useState<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioSecurityData>();
  const [openSecurityDrawer] = useModal(Modal.EditScenarioSecurityDrawer);

  const scenario = useScenario(application, scenarioId, { useErrorBoundary: true });
  const { data: availableScorecards } = useAvailableScorecards(application, scenarioId);
  const updateScenario = useUpdateScenario();
  const deleteScenario = useDeleteScenario();
  const { addNotification } = useNotifications();

  const [formState, setFormState] = useState<
    Pick<EditScenarioSchemaType, 'debtServicingMethod' | 'debtServicingBusinesses'>
  >({
    debtServicingMethod: scenario?.data?.debtServicingMethod ?? null,
    debtServicingBusinesses: scenario?.data?.debtServicingBusinesses?.map((business) => business.id) ?? [],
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
    ...(scenario.data
      ? {
          values: {
            id: scenario.data.id,
            name: scenario.data.name,
            description: scenario.data.description,
            securityComments: scenario.data.securityComments,
            proposedCreditConditions: scenario.data.proposedCreditConditions,
            proposedPricing: scenario.data.proposedPricing,
            recommendations: scenario.data.recommendations,
            debtServicingMethod: scenario.data.hasConsolidatedGroup
              ? scenario.data.debtServicingMethod
              : EnumsCommercialLendingDebtServicingMethod.SelectBusinesses,
            debtServicingBusinesses: scenario.data.debtServicingBusinesses.map((business) => business.id),
          },
        }
      : null),
    mode: 'onChange',
    resolver: zodResolver(editScenarioSchema),
  });
  const { control, register, watch, handleSubmit, getValues } = methods;

  const handleSaveScenario = useCallback(() => {
    handleSubmit(
      (data) => {
        updateScenario.mutate(
          {
            application,
            scenario: scenarioId,
            data,
          },
          {
            onSuccess: () => navigate('../'),
            onError: () => addNotification({ title: 'Failed to update scenario', severity: 'error' }),
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [application, handleSubmit, navigate, addNotification, scenarioId, updateScenario]);

  const handleDeleteScenario = useCallback(() => {
    if (!scenario) return;

    deleteScenario.mutate(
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
    updateScenario.mutate(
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

  if (scenario.isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size="lg" disableGutters={false}>
      <PageHeader>
        <NavigationBack label={'Scenarios'} buttonProps={{ onClick: () => navigate('../') }} />

        <PageTitle title={'Edit Scenario'} />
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
              borrowingEntities={scenario.data?.entities}
              totalExistingAmountFinanced={scenario.data?.totalExistingAmountFinanced}
              totalExistingMonthlyRepayment={scenario.data?.totalExistingMonthlyRepayment}
              totalProposedAmountFinanced={scenario.data?.totalProposedAmountFinanced}
              totalProposedMonthlyRepayment={scenario.data?.totalProposedMonthlyRepayment}
              totalFacilityCount={scenario.data?.totalFacilityCount}
              addBorrowingEntityButtonProps={{
                onClick: handleAddBorrowingEntity,
              }}
              onClickBorrowingEntity={(entity) => {
                navigate(`./${entity.id}`);
              }}
            />

            <UseOfFundsTable
              totalAdditionalFunds={scenario.data?.totalAdditionalFunds}
              totalAmountFinanced={scenario.data?.totalAmountFinanced}
              sourcesOfAdditionalFunds={scenario.data?.sourcesOfAdditionalFunds}
            />

            <SecuritiesTable securities={scenario.data?.securities} onClickAddEditSecurity={handleAddEditSecurity} />

            <DebtServicingRatios
              debtRatios={debtRatios}
              scorecards={availableScorecards}
              hasConsolidatedGroup={scenario.data?.hasConsolidatedGroup}
              hasSummarisedFinancials={scenario.data?.hasSummarisedFinancials}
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
            loading: updateScenario.isLoading,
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
