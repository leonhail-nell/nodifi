import {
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
import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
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
      headers: data?.map((period) => period.year) || [],
      rows: [
        {
          label: 'EBITDAO',
          values:
            data?.map((period) => ({
              year: period.year,
              value: String(period.ebitdao.currency),
            })) || [],
        },
      ],
    }),
    [data]
  );

  return (
    <TableContainer>
      <Table id="business-valuation-table">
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
                    {value.value}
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
                <Typography>{field.indicativeValuation}</Typography>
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
                  <Typography>{field.indicativeValuationAverageEbitdao}</Typography>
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
  const { mutate: updateFinancialAnalysis } = useUpdateFinancialAnalysis();
  const { application, node: nodeId } = useParams();
  const roleTree = useRoleTree(application);
  const node = useNode(application, nodeId);
  const business = useBusiness(application, node.data?.entity.id);
  const notification = useNotifications();
  const navigate = useNavigate();
  const { mutate: updateIndicativeValuation, isLoading } = useIndicativeValuation();
  const financialAnalysis = useFinancialAnalysis(
    application,
    business.data?.financialScorecardId ?? roleTree?.data?.financialScorecardId
  );
  const debounceMutation = debounce(updateIndicativeValuation, 500);

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { control, handleSubmit, watch, setValue, setFocus } = useFormContext<EditFinancialAnalysisSchemaType>();

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) =>
        updateFinancialAnalysis(
          { application, calculator: business.data?.financialScorecardId, data },
          {
            onSuccess: () => navigate('../industry-analysis'),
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
            calculator: business.data?.financialScorecardId,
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
                  indicativeValuation: period.indicativeValuation.currency,
                  indicativeValuationAverageEbitdao: response.indicativeValuationAveEbitdao.currency,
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
  }, [
    application,
    business.data?.financialScorecardId,
    debounceMutation,
    notification,
    setFocus,
    setValue,
    updateIndicativeValuation,
    watch,
  ]);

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
        }}
      />
    </PageContainer>
  );
};
