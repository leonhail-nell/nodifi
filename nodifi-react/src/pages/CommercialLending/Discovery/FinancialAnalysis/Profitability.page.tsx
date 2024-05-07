import {
  CheckboxField,
  EbitdaoChart,
  GrossProfitMarginChart,
  NetProfitMarginChart,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ReturnOnTotalAssetsChart,
  ReturnOnTotalEquityChart,
  RevenueGrowthChart,
  StyledTableRow,
  TextEditorField,
} from '@/components';
import { useBusiness, useFinancialAnalysis, useNode, useRoleTree, useUpdateFinancialAnalysis } from '@/hooks';
import { useNotifications } from '@/providers';
import { FinancialAnalysisTableData } from '@/types';
import {
  Box,
  FormControlLabel,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { Dispatch, SetStateAction, useCallback, useEffect, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { useNavigate, useOutletContext, useParams } from 'react-router-dom';
import { EditFinancialAnalysisSchemaType } from '../../../../components/Blocks/CommercialLending/Discovery/FinancialAnalysis/Profitability/EditFinancialAnalysis.schema';

export const ProfitabilityTable = ({
  data,
}: {
  data?: App.Calculators.Data.FinancialAnalysisData['profitability']['data'];
}) => {
  const transformedData: FinancialAnalysisTableData = useMemo(
    () => ({
      headers: data?.map((period) => period.year) || [],
      rows: [
        {
          label: 'Revenue Growth %',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period.revenueGrowth !== null ? `${period.revenueGrowth}%` : '',
            })) || [],
        },
        {
          label: 'Gross Profit Margin %',
          values:
            data?.map((period) => ({
              year: period.year,
              value: `${period.grossProfitMarginPercentage}%`,
            })) || [],
        },
        {
          label: 'Net Profit Margin %',
          values:
            data?.map((period) => ({
              year: period.year,
              value: `${period.netProfitMarginPercentage}%`,
            })) || [],
        },
        {
          label: 'Return on Total Assets %',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period.returnOnAssets !== null ? `${period.returnOnAssets}%` : '',
            })) || [],
        },
        {
          label: 'Return on Total Equity %',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period.returnOnEquity !== null ? `${period.returnOnEquity}%` : '',
            })) || [],
        },
      ],
    }),
    [data]
  );

  return (
    <TableContainer>
      <Table aria-label="collapsible table" id="securities-table">
        <TableHead>
          <TableRow sx={{ cursor: 'auto' }}>
            <TableCell width={250}>&nbsp;</TableCell>
            {transformedData.headers.map((header, index) => (
              <TableCell key={index} align={'right'}>
                {header}
              </TableCell>
            ))}
          </TableRow>
        </TableHead>
        <TableBody>
          <StyledTableRow>
            <TableCell colSpan={5}>
              <Typography variant="h6">Profitability Ratios</Typography>
            </TableCell>
          </StyledTableRow>

          {transformedData.rows.map((row, index) => (
            <StyledTableRow key={index}>
              <TableCell>
                <Typography>{row.label}</Typography>
              </TableCell>
              {row.values.map((value, index) => (
                <TableCell key={index} align="right">
                  {value.value}
                </TableCell>
              ))}
            </StyledTableRow>
          ))}
        </TableBody>
      </Table>
    </TableContainer>
  );
};

export const Profitability = () => {
  const navigate = useNavigate();
  const { application, node: nodeId } = useParams();
  const roleTree = useRoleTree(application);
  const node = useNode(application, nodeId);
  const business = useBusiness(application, node.data?.entity.id);
  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { control, watch, handleSubmit } = useFormContext<EditFinancialAnalysisSchemaType>();
  const { mutate: updateFinancialAnalysis } = useUpdateFinancialAnalysis();
  const financialAnalysis = useFinancialAnalysis(
    application,
    business.data?.financialScorecardId ?? roleTree?.data?.financialScorecardId
  );

  const profitabilityCharts = watch('profitabilityCharts');

  const notification = useNotifications();
  const handleSave = useCallback(() => {
    handleSubmit(
      (data) =>
        updateFinancialAnalysis(
          { application, calculator: business.data?.financialScorecardId, data },
          {
            onSuccess: () => navigate('../cash-flow'),
            onError: () =>
              notification.addNotification({
                title: 'Failed to update financial analysis',
                severity: 'error',
              }),
          }
        ),
      // TODO: Remove after integration
      (errors) => console.log('Financial analysis, profitability', errors)
    )();
  }, [application, business.data?.financialScorecardId, handleSubmit, navigate, notification, updateFinancialAnalysis]);

  useEffect(() => {
    setCurrentTab('profitability');
  }, [setCurrentTab]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Profitability'} />
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          <Typography variant="small">
            Overview of the Profitability and the trends over past financial periods. Images from financial spreading
            can be inserted as a summary. Commentary to highlight key trends that provide the context for any changes.
          </Typography>

          <ProfitabilityTable data={financialAnalysis.data?.profitabilityData} />

          <Stack spacing={2}>
            <Typography variant="h6">Charts</Typography>

            <Box>
              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Revenue Growth %'}
                control={<CheckboxField control={control} name={'profitabilityCharts.revenueGrowth'} />}
              />

              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Gross Profit Margin %'}
                control={<CheckboxField control={control} name={'profitabilityCharts.grossProfitMargin'} />}
              />

              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Net Profit Margin %'}
                control={<CheckboxField control={control} name={'profitabilityCharts.netProfitMargin'} />}
              />

              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'EBITDAO'}
                control={<CheckboxField control={control} name={'profitabilityCharts.ebitdao'} />}
              />

              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Return on Total Assets %'}
                control={<CheckboxField control={control} name={'profitabilityCharts.returnOnTotalAssets'} />}
              />

              <FormControlLabel
                sx={{ marginRight: 3, marginLeft: 0 }}
                label={'Return on Total Equity'}
                control={<CheckboxField control={control} name={'profitabilityCharts.returnOnTotalEquity'} />}
              />
            </Box>

            {profitabilityCharts.revenueGrowth && (
              <RevenueGrowthChart
                data={financialAnalysis.data?.profitabilityData.filter((val) => val.revenueGrowth !== null)}
              />
            )}

            {profitabilityCharts.grossProfitMargin && (
              <GrossProfitMarginChart data={financialAnalysis.data?.profitabilityData} />
            )}

            {profitabilityCharts.netProfitMargin && (
              <NetProfitMarginChart data={financialAnalysis.data?.profitabilityData} />
            )}

            {profitabilityCharts.ebitdao && <EbitdaoChart data={financialAnalysis.data?.profitabilityData} />}

            {profitabilityCharts.returnOnTotalAssets && (
              <ReturnOnTotalAssetsChart
                data={financialAnalysis.data?.profitabilityData.filter((val) => val.returnOnAssets !== null)}
              />
            )}

            {profitabilityCharts.returnOnTotalEquity && (
              <ReturnOnTotalEquityChart
                data={financialAnalysis.data?.profitabilityData.filter((val) => val.returnOnEquity !== null)}
              />
            )}

            <Controller
              control={control}
              name={'profitabilityComments'}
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
        </Stack>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
      />
    </PageContainer>
  );
};
