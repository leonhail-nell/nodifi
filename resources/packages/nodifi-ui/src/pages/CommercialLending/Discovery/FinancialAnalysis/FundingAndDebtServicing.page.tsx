import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import {
  Box,
  FormControlLabel,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableRow,
  Typography,
} from '@mui/material';
import { Dispatch, SetStateAction, useCallback, useEffect, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { useOutletContext, useParams } from 'react-router-dom';
import {
  AnalysisTableHeader,
  CheckboxField,
  DebtToAssetsChart,
  DebtToEbitdaChart,
  DebtToEquityChart,
  FormulaDrawer,
  InterestCoverChart,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  StyledTableRow,
  TextEditorField,
} from '../../../../components';
import { Modal } from '../../../../constants';
import {
  useBusiness,
  useFinancialAnalysis,
  useModal,
  useNode,
  useRoleTree,
  useUpdateFinancialAnalysis,
} from '../../../../hooks';
import { useNotifications } from '../../../../providers';
import { EditFinancialAnalysisSchemaType } from '../../../../schemas';
import { FinancialAnalysisTableData } from '../../../../types';

export const ExistingServicingRatiosTable = ({
  data,
}: {
  data?: App.Calculators.Data.FinancialAnalysisData['fundingAndServicing']['data'];
}) => {
  const transformedData: FinancialAnalysisTableData = useMemo(
    () => ({
      headers:
        data?.map((period) => ({
          title: period.year,
          isAnnualised: period.isAnnualised,
        })) || [],
      rows: [
        {
          label: 'Debt To Assets',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.debtToAssets),
            })) || [],
        },
        {
          label: 'Debt To Equity',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.debtToEquity),
            })) || [],
        },
        {
          label: 'Debt to EBITDA',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.debtToEbitda),
            })) || [],
        },
        {
          label: 'Interest Cover ("ICR")',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.interestCover),
            })) || [],
        },
      ],
    }),
    [data]
  );

  return (
    <TableContainer>
      <Table id="existing-service-ratios-table">
        <AnalysisTableHeader headers={transformedData.headers} />
        <TableBody>
          <TableRow>
            <TableCell colSpan={5}>
              <Typography variant="h6">Existing Servicing Ratios</Typography>
            </TableCell>
          </TableRow>

          {transformedData.rows.map((row, index) => (
            <StyledTableRow key={index} noHover noCursor>
              <TableCell>
                <Typography>{row.label}</Typography>
              </TableCell>
              {row.values.map((value, index) => (
                <TableCell key={index} align="right">
                  {Number(value.value).toFixed(2)}
                </TableCell>
              ))}
            </StyledTableRow>
          ))}
        </TableBody>
      </Table>
    </TableContainer>
  );
};

export const FundingAndDebtServicing = () => {
  const { mutate: updateFinancialAnalysis, isLoading: updateFinancialAnalysisIsLoading } = useUpdateFinancialAnalysis();
  const { application, node: nodeId } = useParams();
  const [openFormulas] = useModal(Modal.FormulaDrawer);
  const roleTree = useRoleTree(application);
  const node = useNode(application, nodeId);
  const business = useBusiness(application, node.data?.entity.id);
  const notification = useNotifications();
  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'View Formulas',
        onClick: openFormulas,
        icon: HelpOutlineOutlinedIcon,
        variant: 'text',
      },
    ];
  }, [openFormulas]);
  const calculator = useMemo(
    () => business.data?.financialScorecardId ?? roleTree?.data?.financialScorecardId,
    [business.data?.financialScorecardId, roleTree?.data?.financialScorecardId]
  );
  const financialAnalysis = useFinancialAnalysis(application, calculator);

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { control, handleSubmit, watch } = useFormContext<EditFinancialAnalysisSchemaType>();

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) =>
        updateFinancialAnalysis(
          {
            application,
            calculator,
            data,
          },
          {
            onSuccess: () =>
              notification.addNotification({
                title: 'Successfully Saved',
                severity: 'success',
              }),
            onError: () =>
              notification.addNotification({
                title: 'Failed to update financial analysis',
                severity: 'error',
              }),
          }
        ),
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [application, calculator, handleSubmit, notification, updateFinancialAnalysis]);

  const fundingAndServicingCharts = watch('fundingAndServicingCharts');

  useEffect(() => {
    setCurrentTab('funding-debt-servicing');
  }, [setCurrentTab]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Funding and Debt Servicing'} actions={pageActions} />
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          <ExistingServicingRatiosTable data={financialAnalysis.data?.fundingAndServicingData} />

          <Typography variant="h6">Charts</Typography>

          <Box>
            <FormControlLabel
              sx={{ marginRight: 3, marginLeft: 0 }}
              label={'Debt To Assets'}
              data-testid={'fundingAndServicingCharts.debtToAssets'}
              control={<CheckboxField control={control} name={'fundingAndServicingCharts.debtToAssets'} />}
            />

            <FormControlLabel
              sx={{ marginRight: 3, marginLeft: 0 }}
              label={'Debt to Equity'}
              data-testid={'fundingAndServicingCharts.debtToEquity'}
              control={<CheckboxField control={control} name={'fundingAndServicingCharts.debtToEquity'} />}
            />

            <FormControlLabel
              sx={{ marginRight: 3, marginLeft: 0 }}
              label={'Debt to EBITDA'}
              data-testid={'fundingAndServicingCharts.debtToEbitda'}
              control={<CheckboxField control={control} name={'fundingAndServicingCharts.debtToEbitda'} />}
            />

            <FormControlLabel
              sx={{ marginRight: 3, marginLeft: 0 }}
              label={'Interest Cover'}
              data-testid={'fundingAndServicingCharts.interestCover'}
              control={<CheckboxField control={control} name={'fundingAndServicingCharts.interestCover'} />}
            />
          </Box>

          {fundingAndServicingCharts.debtToAssets && (
            <DebtToAssetsChart data={financialAnalysis.data?.fundingAndServicingData} />
          )}

          {fundingAndServicingCharts.debtToEquity && (
            <DebtToEquityChart data={financialAnalysis.data?.fundingAndServicingData} />
          )}

          {fundingAndServicingCharts.debtToEbitda && (
            <DebtToEbitdaChart data={financialAnalysis.data?.fundingAndServicingData} />
          )}

          {fundingAndServicingCharts.interestCover && (
            <InterestCoverChart data={financialAnalysis.data?.fundingAndServicingData} />
          )}

          <Controller
            control={control}
            name={'fundingAndServicingComments'}
            render={({ field }) => (
              <TextEditorField
                {...field}
                editable={true}
                sx={(theme) => ({
                  minHeight: theme.spacing(25),
                })}
              />
            )}
          />
        </Stack>
      </PageContent>

      <FormulaDrawer />

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: updateFinancialAnalysisIsLoading,
          },
        }}
      />
    </PageContainer>
  );
};
