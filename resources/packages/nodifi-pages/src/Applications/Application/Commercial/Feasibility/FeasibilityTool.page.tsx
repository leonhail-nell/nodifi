import Delete from '@mui/icons-material/Delete';
import { Stack, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { CalculatorsEnumsCalculatorType, KeyOfCalculatorsEnumsCalculatorType } from '@nodifi/types';
import {
  ActionButtons,
  BASCalculatorForm,
  DeleteDialog,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleActionButtons,
  PropertyDevelopmentFundingWorksheetForm,
  StatementOfPositionForm,
  useBusinessActivityStatementForm,
  useBusinessActivityStatementFormExport,
  useDeleteCalculator,
  useGetCalculator,
  useNotifications,
  usePropertyDevelopmentFundingWorksheetForm,
  usePropertyDevelopmentFundingWorksheetFormExport,
  useStatementOfPositionForm,
  useStatementOfPositionFormExport,
  useWeightedAverageLeaseExpiryForm,
  useWeightedAverageLeaseExpiryFormExport,
  WeightedAverageLeaseExpiryForm,
} from '@nodifi/ui';
import { mapWithIndexAndFilterInvalidRows } from '@nodifi/ui/src/hooks/PropertyDevelopmentFundingWorksheet/usePropertyDevelopmentFundingWorksheet';
import { toPascalCase } from '@nodifi/utils';
import { ReactNode, useCallback, useMemo, useState } from 'react';
import { FormProvider } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

type AvailableToolsType = Exclude<
  KeyOfCalculatorsEnumsCalculatorType,
  'FinancialScorecard' | 'BusinessPlan' | 'TenancySchedule' | 'AmortisationCalculator'
>;

const FeasibilityTool = () => {
  const { application, toolType, calculator } = useParams();
  const [deleteDialogOpen, setDeleteDialogOpen] = useState(false);
  const { isFetching } = useGetCalculator(application, calculator, { throwOnError: true });

  const notification = useNotifications();
  const { mutate: deleteCalculator } = useDeleteCalculator();

  const { methods: statementOfPositionMethods, store: statementOfPositionStore } = useStatementOfPositionForm();
  const {
    methods: businessActivityStatementMethods,
    store: businessActivityStatementStore,
    getValues: getBusinessActivityStatementValues,
  } = useBusinessActivityStatementForm();
  const { methods: propertyDevelopmentFundingWorksheetMethods, store: propertyDevelopmentFundingWorksheetStore } =
    usePropertyDevelopmentFundingWorksheetForm();
  const { methods: weightedAverageLeaseExpiryMethods, store: weightedAverageLeaseExpiryStore } =
    useWeightedAverageLeaseExpiryForm();

  const { handleExport: statementOfPositionExport, isLoading: statementOfPositionLoading } =
    useStatementOfPositionFormExport(statementOfPositionMethods.handleSubmit);
  const { handleExport: businessActivityStatementExport, isLoading: businessActivityStatementLoading } =
    useBusinessActivityStatementFormExport(getBusinessActivityStatementValues);
  const {
    handleExport: propertyDevelopmentFundingWorksheetExport,
    isLoading: propertyDevelopmentFundingWorksheetLoading,
  } = usePropertyDevelopmentFundingWorksheetFormExport(propertyDevelopmentFundingWorksheetMethods.handleSubmit);

  const { handleExport: weightedAverageLeaseExpiryExport, isLoading: weightedAverageLeaseExpiryLoading } =
    useWeightedAverageLeaseExpiryFormExport(weightedAverageLeaseExpiryMethods.handleSubmit);

  const navigate = useNavigate();

  const AvailableTools: Record<
    AvailableToolsType,
    {
      title: string;
      handleSave: () => void;
      Component: () => ReactNode;
    }
  > = useMemo(
    () => ({
      ['StatementOfPosition']: {
        title: CalculatorsEnumsCalculatorType.StatementOfPosition,
        handleSave: statementOfPositionStore,
        Component: () => (
          <FormProvider {...statementOfPositionMethods}>
            <StatementOfPositionForm />
          </FormProvider>
        ),
      },
      ['BusinessActivityStatement']: {
        title: 'BAS Profit Calculator',
        handleSave: businessActivityStatementStore,
        Component: () => (
          <FormProvider {...businessActivityStatementMethods}>
            <BASCalculatorForm />
          </FormProvider>
        ),
      },
      ['PropertyDevelopmentFundingWorksheet']: {
        title: CalculatorsEnumsCalculatorType.PropertyDevelopmentFundingWorksheet,
        handleSave: propertyDevelopmentFundingWorksheetStore,
        Component: () => (
          <FormProvider {...propertyDevelopmentFundingWorksheetMethods}>
            <PropertyDevelopmentFundingWorksheetForm />
          </FormProvider>
        ),
      },
      ['WeightedAverageLeaseExpiry']: {
        title: CalculatorsEnumsCalculatorType.WeightedAverageLeaseExpiry,
        handleSave: weightedAverageLeaseExpiryStore,
        Component: () => (
          <FormProvider {...weightedAverageLeaseExpiryMethods}>
            <WeightedAverageLeaseExpiryForm />
          </FormProvider>
        ),
      },
    }),
    [
      statementOfPositionMethods,
      statementOfPositionStore,
      businessActivityStatementMethods,
      businessActivityStatementStore,
      propertyDevelopmentFundingWorksheetMethods,
      propertyDevelopmentFundingWorksheetStore,
      weightedAverageLeaseExpiryMethods,
      weightedAverageLeaseExpiryStore,
    ]
  );

  const statementOfPositionExportDisabled = statementOfPositionMethods.getValues('input.parties').length < 1;

  const propertyDevelopmentExportDisabled =
    mapWithIndexAndFilterInvalidRows(propertyDevelopmentFundingWorksheetMethods.getValues('input.properties')).length <
      1 || propertyDevelopmentFundingWorksheetMethods.getValues('input.calculatorName') === '';

  const businessActivityStatementExportDisabled = getBusinessActivityStatementValues('input.name') === '';

  const weightedAverageLeaseExpiryExportDisabled = weightedAverageLeaseExpiryMethods.getValues('input.name') === '';

  const ExportTools: Record<
    AvailableToolsType,
    {
      handleExport: () => void;
      exportDisabled: boolean;
      isLoading: boolean;
    }
  > = useMemo(
    () => ({
      ['StatementOfPosition']: {
        exportDisabled: statementOfPositionExportDisabled,
        handleExport: statementOfPositionExport,
        isLoading: statementOfPositionLoading,
      },
      ['BusinessActivityStatement']: {
        exportDisabled: businessActivityStatementExportDisabled,
        handleExport: businessActivityStatementExport,
        isLoading: businessActivityStatementLoading,
      },
      ['PropertyDevelopmentFundingWorksheet']: {
        exportDisabled: propertyDevelopmentExportDisabled,
        handleExport: propertyDevelopmentFundingWorksheetExport,
        isLoading: propertyDevelopmentFundingWorksheetLoading,
      },
      ['WeightedAverageLeaseExpiry']: {
        exportDisabled: weightedAverageLeaseExpiryExportDisabled,
        handleExport: weightedAverageLeaseExpiryExport,
        isLoading: weightedAverageLeaseExpiryLoading,
      },
    }),
    [
      statementOfPositionExportDisabled,
      statementOfPositionExport,
      statementOfPositionLoading,
      businessActivityStatementExportDisabled,
      businessActivityStatementExport,
      businessActivityStatementLoading,
      propertyDevelopmentExportDisabled,
      propertyDevelopmentFundingWorksheetExport,
      propertyDevelopmentFundingWorksheetLoading,
      weightedAverageLeaseExpiryExportDisabled,
      weightedAverageLeaseExpiryExport,
      weightedAverageLeaseExpiryLoading,
    ]
  );

  const { title, handleSave, Component } = AvailableTools[toPascalCase(toolType || '') as AvailableToolsType];

  const { handleExport, exportDisabled, isLoading } = ExportTools[toPascalCase(toolType || '') as AvailableToolsType];

  const pageActions = useMemo((): ActionButtons[] => {
    return [
      {
        label: 'Export',
        onClick: handleExport,
        variant: 'light',
        disabled: exportDisabled,
        loading: isLoading,
      },
    ];
  }, [handleExport, exportDisabled, isLoading]);

  const backRedirect = useMemo(
    () =>
      calculator
        ? paths.applications.application.commercial.feasibility.href(application)
        : paths.applications.application.commercial.feasibility.tools.href(application),
    [application, calculator]
  );

  const handleDelete = useCallback(() => {
    deleteCalculator(
      { application, calculator },
      {
        onError: () => {
          notification.addNotification({
            title: `Failed to delete ${title}`,
            severity: 'error',
          });
        },
        onSettled: () => {
          setDeleteDialogOpen(false);
          navigate(paths.applications.application.commercial.feasibility.href(application));
        },
      }
    );
  }, [application, deleteCalculator, calculator, notification, navigate, title]);

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size="xl" disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={'Feasibility'} to={backRedirect} />}
          title={title}
          endAdornment={<PageTitleActionButtons actions={pageActions} />}
        />
      </PageHeader>

      <PageContent>
        <Component />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(backRedirect),
        }}
        tertiaryAction={
          (calculator && {
            text: 'Delete',
            onClick: () => setDeleteDialogOpen(true),
            buttonProps: {
              variant: 'text',
              color: 'error',
            },
            icon: Delete,
          }) ||
          undefined
        }
      />

      <DeleteDialog
        title={`Delete ${title}`}
        onDelete={handleDelete}
        onClose={() => setDeleteDialogOpen(false)}
        onCancel={() => setDeleteDialogOpen(false)}
        open={deleteDialogOpen}
      >
        <Stack spacing={4}>
          <Typography>
            Are you sure you want to delete this {title} Calculator? This action can not be undone.
          </Typography>
        </Stack>
      </DeleteDialog>
    </PageContainer>
  );
};

export default FeasibilityTool;
