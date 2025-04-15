import HelpOutlineOutlinedIcon from '@mui/icons-material/HelpOutlineOutlined';
import { Stack, Table, TableBody, TableCell, TableContainer, TableRow, Typography } from '@mui/material';
import debounce from 'lodash/debounce';
import { Dispatch, SetStateAction, useCallback, useEffect, useMemo } from 'react';
import { Controller, useFieldArray, useFormContext } from 'react-hook-form';
import { useOutletContext, useParams } from 'react-router-dom';
import {
  AnalysisTableHeader,
  FormulaDrawer,
  MaskedNumberField,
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
  useIndicativeValuation,
  useModal,
  useNode,
  useRoleTree,
  useUpdateFinancialAnalysis,
} from '../../../../hooks';
import { useNotifications } from '../../../../providers';
import { EditFinancialAnalysisSchemaType } from '../../../../schemas';
import { FinancialAnalysisTableData } from '../../../../types';
import { formatCurrency } from '../../../../utils';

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
          label: 'EBITDA',
          values:
            data?.map((period) => ({
              year: period.year,
              value: period.ebitda.value,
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
              <Typography>EBITDA Multiplier</Typography>
            </TableCell>

            {fields.map((field, index) => (
              <TableCell key={field.id} align="right">
                <MaskedNumberField
                  disabled={isLoading}
                  key={field.id}
                  id={`ebitdaMultiplier-${index}`}
                  control={control}
                  name={`indicativeValuation.${index}.ebitdaMultiplier`}
                  thousandSeparator={false}
                  decimalScale={2}
                  value={field.ebitdaMultiplier}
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
              <Typography>Indicative Valuation - Ave. EBITDA</Typography>
            </TableCell>

            {fields.map((field, index) => {
              const lastColumn = index === fields.length - 1;

              return lastColumn ? (
                <TableCell key={field.id} align={'right'}>
                  <Typography>{formatCurrency(field.indicativeValuationAverageEbitda, 0)}</Typography>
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
  const [openFormulas] = useModal(Modal.FormulaDrawer);
  const roleTree = useRoleTree(application);
  const node = useNode(application, nodeId);
  const business = useBusiness(application, node.data?.entity.id);
  const notification = useNotifications();
  const { mutate: updateIndicativeValuation, isLoading } = useIndicativeValuation();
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
  const debounceMutation = debounce(updateIndicativeValuation, 500);

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { control, handleSubmit, watch, setValue, setFocus } = useFormContext<EditFinancialAnalysisSchemaType>();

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

  useEffect(() => {
    setCurrentTab('business-value');
  }, [setCurrentTab]);

  useEffect(() => {
    const subscription = watch((value, { name, type }) => {
      if (
        (name === 'indicativeValuation.0.ebitdaMultiplier' ||
          name === 'indicativeValuation.1.ebitdaMultiplier' ||
          name === 'indicativeValuation.2.ebitdaMultiplier' ||
          name === 'indicativeValuation.3.ebitdaMultiplier') &&
        type === 'change'
      ) {
        debounceMutation(
          {
            application,
            calculator,
            data: value.indicativeValuation?.map((period) => ({
              year: period?.year || '',
              ebitdaMultiplier: period?.ebitdaMultiplier || '0',
            })),
          },
          {
            onSuccess: (response) => {
              setValue(
                'indicativeValuation',
                response.data.map((period) => ({
                  year: period.year,
                  ebitdaMultiplier: String(period.ebitdaMultiplier),
                  indicativeValuation: period.indicativeValuation.value,
                  indicativeValuationAverageEbitda: response.indicativeValuationAveEbitda.value,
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
        <PageTitle title={'Business Value'} actions={pageActions} />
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
