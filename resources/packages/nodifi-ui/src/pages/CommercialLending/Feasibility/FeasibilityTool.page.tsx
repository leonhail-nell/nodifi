import Delete from '@mui/icons-material/Delete';
import { Stack, Typography } from '@mui/material';
import { CalculatorsEnumsCalculatorType, KeyOfCalculatorsEnumsCalculatorType } from '@nodifi/types';
import { ReactNode, useCallback, useMemo, useState } from 'react';
import { FormProvider } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  BASCalculatorForm,
  DeleteDialog,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  PropertyDevelopmentFundingWorksheetForm,
  StatementOfPositionForm,
  WeightedAverageLeaseExpiryForm,
} from '../../../components';
import {
  useBusinessActivityStatementForm,
  useBusinessActivityStatementFormExport,
  useDeleteCalculator,
  usePropertyDevelopmentFundingWorksheetForm,
  usePropertyDevelopmentFundingWorksheetFormExport,
  useStatementOfPositionForm,
  useStatementOfPositionFormExport,
  useWeightedAverageLeaseExpiryForm,
  useWeightedAverageLeaseExpiryFormExport,
} from '../../../hooks';
import { mapWithIndexAndFilterInvalidRows } from '../../../hooks/PropertyDevelopmentFundingWorksheet/usePropertyDevelopmentFundingWorksheet';
import { useNotifications } from '../../../providers';
import { toPascalCase } from '../../../utils';

export type AvailableToolsType = Exclude<
  KeyOfCalculatorsEnumsCalculatorType,
  'FinancialScorecard' | 'BusinessPlan' | 'TenancySchedule' | 'AmortisationCalculator'
>;

export const FeasibilityTool = () => {
  const { application, toolType, calculator } = useParams();
  const [deleteDialogOpen, setDeleteDialogOpen] = useState(false);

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

  const pageTitleActions = useMemo((): PageTitleProps['actions'] => {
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
          navigate('../../../');
        },
      }
    );
  }, [application, deleteCalculator, calculator, notification, navigate, title]);

  return (
    <PageContainer size="lg" disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label={'Feasibility'}
          buttonProps={{ onClick: () => navigate(calculator ? '../../../' : '../../') }}
        />
        <PageTitle title={title} actions={pageTitleActions} />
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
          onClick: () => navigate(calculator ? '../../../' : '../../'),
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
