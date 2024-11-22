import {
  AnalysisTableHeader,
  MaskedNumberField,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  StyledTableRow,
  TextEditorField,
} from '@/components';
import {
  useBusiness,
  useFinancialAnalysis,
  useIndicativeValuation,
  useNode,
  useRoleTree,
  useUpdateFinancialAnalysis,
} from '@/hooks';
import { useNotifications } from '@/providers';
import { EditFinancialAnalysisSchemaType } from '@/schemas';
import { FinancialAnalysisTableData } from '@/types';
import { formatCurrency } from '@/utils';
import { Stack, Table, TableBody, TableCell, TableContainer, TableRow, Typography } from '@mui/material';
import debounce from 'lodash/debounce';
import { Dispatch, SetStateAction, useCallback, useEffect, useMemo } from 'react';
import { Controller, useFieldArray, useFormContext } from 'react-hook-form';
import { useNavigate, useOutletContext, useParams } from 'react-router-dom';

export const BusinessValueTable = ({
  data,
  isLoading = false,
}: {
  isLoading: boolean;
  data?: App.Calculators.Data.FinancialAnalysisData['businessValue']['data'];
}) => {
  const { control } = useFormContext<EditFinancialAnalysisSchemaType>();

  const { fields } = useFieldArray({
    name: 'indicativeValuation',
    control,
  });

  const transformedData: FinancialAnalysisTableData = useMemo(
    () => ({
      headers:
        data?.map((period) => ({
          title: period.year,
          isAnnualised: period.isAnnualised,
        })) || [],
      rows: [
        {
          label: 'EBITDAO',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period.ebitdao.value,
            })) || [],
        },
      ],
    }),
    [data]
  );

  return (
    <TableContainer>
      <Table id="business-valuation-table">
        <AnalysisTableHeader headers={transformedData.headers} />
        <TableBody>
          <TableRow>
            <TableCell colSpan={5}>
              <Typography variant="h6">Business Valuation</Typography>
            </TableCell>
          </TableRow>

          {transformedData.rows.map((row, index) => (
            <StyledTableRow key={index}>
              <TableCell>
                <Typography>{row.label}</Typography>
              </TableCell>

              {row.values.map((value, index) => {
                return (
                  <TableCell key={index} align="right">
                    {formatCurrency(value.value, 0)}
                  </TableCell>
                );
              })}
            </StyledTableRow>
          ))}

          <StyledTableRow>
            <TableCell>
              <Typography>EBITDAO Multiplier</Typography>
            </TableCell>

            {fields.map((field, index) => (
              <TableCell key={field.id} align="right">
                <MaskedNumberField
                  disabled={isLoading}
                  key={field.id}
                  id={`ebitdaoMultiplier-${index}`}
                  control={control}
                  name={`indicativeValuation.${index}.ebitdaoMultiplier`}
                  thousandSeparator={false}
                  decimalScale={2}
                  value={field.ebitdaoMultiplier}
                  maxValue={1000}
                />
              </TableCell>
            ))}
          </StyledTableRow>

          <StyledTableRow>
            <TableCell>
              <Typography>Indicative Valuation</Typography>
            </TableCell>

            {fields.map((field) => (
              <TableCell key={field.id} align={'right'}>
                <Typography>{formatCurrency(field.indicativeValuation, 0)}</Typography>
              </TableCell>
            ))}
          </StyledTableRow>

          <StyledTableRow>
            <TableCell>
              <Typography>Indicative Valuation - Ave. EBITDAO</Typography>
            </TableCell>

            {fields.map((field, index) => {
              const lastColumn = index === fields.length - 1;

              return lastColumn ? (
                <TableCell key={field.id} align={'right'}>
                  <Typography>{formatCurrency(field.indicativeValuationAverageEbitdao, 0)}</Typography>
                </TableCell>
              ) : (
                <TableCell key={field.id} align={'right'}></TableCell>
              );
            })}
          </StyledTableRow>
        </TableBody>
      </Table>
    </TableContainer>
  );
};

export const BusinessValue = () => {
  const { mutate: updateFinancialAnalysis, isLoading: updateFinancialAnalysisIsLoading } = useUpdateFinancialAnalysis();
  const { application, node: nodeId } = useParams();
  const roleTree = useRoleTree(application);
  const node = useNode(application, nodeId);
  const business = useBusiness(application, node.data?.entity.id);
  const notification = useNotifications();
  const navigate = useNavigate();
  const { mutate: updateIndicativeValuation, isLoading } = useIndicativeValuation();
  const calculator = useMemo(
    () => business.data?.financialScorecardId ?? roleTree?.data?.financialScorecardId,
    [business.data?.financialScorecardId, roleTree?.data?.financialScorecardId]
  );

  const financialAnalysis = useFinancialAnalysis(application, calculator);
  const debounceMutation = debounce(updateIndicativeValuation, 500);

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { control, handleSubmit, watch, setValue, setFocus } = useFormContext<EditFinancialAnalysisSchemaType>();

  const handleSave = useCallback(() => {
    handleSubmit((data) =>
      updateFinancialAnalysis(
        {
          application,
          calculator,
          data,
        },
        {
          onSuccess: () => navigate('../industry-analysis'),
          onError: () =>
            notification.addNotification({
              title: 'Failed to update financial analysis',
              severity: 'error',
            }),
        }
      )
    )();
  }, [application, calculator, handleSubmit, navigate, notification, updateFinancialAnalysis]);

  useEffect(() => {
    setCurrentTab('business-value');
  }, [setCurrentTab]);

  useEffect(() => {
    const subscription = watch((value, { name, type }) => {
      if (
        (name === 'indicativeValuation.0.ebitdaoMultiplier' ||
          name === 'indicativeValuation.1.ebitdaoMultiplier' ||
          name === 'indicativeValuation.2.ebitdaoMultiplier' ||
          name === 'indicativeValuation.3.ebitdaoMultiplier') &&
        type === 'change'
      ) {
        debounceMutation(
          {
            application,
            calculator,
            data: value.indicativeValuation?.map((period) => ({
              year: period?.year || '',
              ebitdaoMultiplier: period?.ebitdaoMultiplier || '0',
            })),
          },
          {
            onSuccess: (response) => {
              setValue(
                'indicativeValuation',
                response.data.map((period) => ({
                  year: period.year,
                  ebitdaoMultiplier: String(period.ebitdaoMultiplier),
                  indicativeValuation: period.indicativeValuation.value,
                  indicativeValuationAverageEbitdao: response.indicativeValuationAveEbitdao.value,
                }))
              );

              setTimeout(() => setFocus(name), 0);
            },
            onError: () =>
              notification.addNotification({
                title: 'Failed to refresh indicative valuation values',
                severity: 'error',
              }),
          }
        );
      }
    });

    return () => subscription.unsubscribe();
  }, [application, calculator, debounceMutation, notification, setFocus, setValue, updateIndicativeValuation, watch]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Business Value'} />
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          <BusinessValueTable data={financialAnalysis.data?.businessValueData} isLoading={isLoading} />

          <Controller
            control={control}
            name={'businessValue'}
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
