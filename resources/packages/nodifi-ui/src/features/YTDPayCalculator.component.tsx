import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
import { CalculatorsYearToDateWagesEnumsFrequency, CalculatorsYearToDateWagesEnumsType } from '@nodifi/types';
import { format, subYears } from 'date-fns';
import { ReactElement, useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import { NavigationBack, PageContainer, PageHeader, PageTitle, YTDPayCalculatorForm } from '../components';
import { NodifiIntegrations, ytdPayCalculatorHeader } from '../constants';
import { useEmbed, useYTDPayCalculator } from '../hooks';
import { YTDPayCalculatorFormSchema, type YTDPayCalculatorFormSchemaType } from '../schemas';

export const YTDPayCalculator = (): ReactElement => {
  const [ytdPayCalculatorForm, setYTDPayCalculatorForm] = useState<YTDPayCalculatorFormSchemaType>();
  const { isContext } = useEmbed();
  const navigate = useNavigate();

  const { data: ytdPayCalculatorData, isFetching: ytdPayCalculatorFetching } =
    useYTDPayCalculator(ytdPayCalculatorForm);

  const methods = useForm<YTDPayCalculatorFormSchemaType>({
    resolver: zodResolver(YTDPayCalculatorFormSchema),
    defaultValues: {
      financialYearStart: format(subYears(new Date(), 1), 'yyyy'),
      paidToDate: undefined,
      payFrequency: CalculatorsYearToDateWagesEnumsFrequency.Monthly,
      income: '',
      type: CalculatorsYearToDateWagesEnumsType.Gross,
      isStartedPriorToFinancialYear: true,
      midYearStartDate: null,
    },
    mode: 'onChange',
  });

  const {
    handleSubmit,
    formState: { isDirty },
    reset,
    getValues,
  } = methods;

  const onSubmit = useCallback(
    (data: YTDPayCalculatorFormSchemaType) => {
      setYTDPayCalculatorForm(data);
      reset(
        {
          financialYearStart: getValues('financialYearStart'),
          paidToDate: getValues('paidToDate'),
          payFrequency: getValues('payFrequency'),
          income: getValues('income'),
          type: getValues('type'),
          isStartedPriorToFinancialYear: getValues('isStartedPriorToFinancialYear'),
          midYearStartDate: getValues('midYearStartDate'),
        },
        { keepValues: true }
      );
    },
    [reset, getValues]
  );

  const handleCalculate = useCallback(() => {
    handleSubmit(onSubmit, (errors) => console.error('Form errors: ', errors))();
  }, [handleSubmit, onSubmit]);

  return (
    <PageContainer size="md">
      <PageHeader>
        <NavigationBack
          label="Tools"
          buttonProps={{ onClick: () => navigate('/tools') }}
          hide={!isContext(NodifiIntegrations.mycrm)}
        />
        <PageTitle title="Year to Date Pay Calculator" />
      </PageHeader>

      <Stack spacing={1}>
        <Typography variant="small">
          This calculator allows you to calculate the gross or net income for an individual based on a single payslip.
        </Typography>

        <FormProvider {...methods}>
          <YTDPayCalculatorForm onCalculate={handleCalculate} loading={ytdPayCalculatorFetching} />
        </FormProvider>

        {ytdPayCalculatorData && (
          <TableContainer>
            <Stack direction="column" spacing={2}>
              <Typography variant="h4">Annualised Results</Typography>
              <Table aria-label="simple table">
                <TableHead sx={(theme) => ({ backgroundColor: theme.palette.grey['100'] })}>
                  <TableRow>
                    <TableCell align="right" colSpan={12}>
                      <Typography variant="body2">Gross</Typography>
                    </TableCell>
                  </TableRow>
                </TableHead>
                <TableBody>
                  {ytdPayCalculatorHeader.map((header, index) => (
                    <TableRow key={index}>
                      <TableCell align="left">
                        <Typography variant="body2">{header.text}</Typography>
                      </TableCell>
                      <TableCell align="right">
                        <Typography variant="body1">
                          {!isDirty ? ytdPayCalculatorData.data[header.field].currency : '-'}
                        </Typography>
                      </TableCell>
                    </TableRow>
                  ))}
                </TableBody>
              </Table>
            </Stack>
          </TableContainer>
        )}
      </Stack>
    </PageContainer>
  );
};
