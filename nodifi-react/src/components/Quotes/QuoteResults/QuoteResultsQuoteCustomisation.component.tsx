import { FieldWrapper, LoanRequirementsFormSchemaType, QuoteCustomisationFormSchemaType } from '@/components';
import { BrokerageMethods, TypeOfBrokerageMethods } from '@/constants';
import { Grid, InputAdornment, TextField, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';
import { NumericFormat } from 'react-number-format';

export const QuoteResultsQuoteCustomisation = ({
  isLoading = false,
  isForBusiness = false,
}: {
  isLoading?: boolean;
  isForBusiness?: boolean;
}) => {
  const {
    formState: { errors },
    control,
    setValue,
    watch,
  } = useFormContext<{
    loanRequirements: LoanRequirementsFormSchemaType;
    quoteCustomisation: QuoteCustomisationFormSchemaType;
  }>();

  const brokerageMethod = watch('quoteCustomisation.brokerageMethod');
  const brokerageAmount = watch('quoteCustomisation.brokerageAmount');
  const purchasePrice = watch('loanRequirements.purchasePrice');

  const handleClickMethod = (method: TypeOfBrokerageMethods) => {
    if (method === brokerageMethod) return;

    if (method === BrokerageMethods.percent) {
      setValue('quoteCustomisation.brokerageAmount', String((Number(brokerageAmount) / Number(purchasePrice)) * 100));
      setValue('quoteCustomisation.preferredRate', '');
    }

    if (method === BrokerageMethods.dollar) {
      setValue('quoteCustomisation.brokerageAmount', String((Number(purchasePrice) / 100) * Number(brokerageAmount)));
      setValue('quoteCustomisation.preferredRate', '');
    }

    if (method === BrokerageMethods.preferredRate) {
      setValue('quoteCustomisation.brokerageMethod', 'preferredRate');
      setValue('quoteCustomisation.brokerageAmount', '');
    }
  };

  const brokerageField = (method?: TypeOfBrokerageMethods) => {
    if (method === BrokerageMethods.dollar) {
      return (
        <Controller
          name="quoteCustomisation.brokerageAmount"
          render={({ field: { onChange, name, value } }) => (
            <NumericFormat
              fullWidth
              customInput={TextField}
              error={!!errors.quoteCustomisation?.brokerageAmount}
              thousandSeparator={true}
              name={name}
              onValueChange={(v) => {
                onChange(v.value);
              }}
              variant="outlined"
              allowNegative={false}
              value={value}
              disabled={isLoading}
              InputProps={{
                startAdornment: <InputAdornment position="start">$</InputAdornment>,
                inputProps: { style: { textAlign: 'right' } },
              }}
            />
          )}
        />
      );
    }

    return (
      <Controller
        name="quoteCustomisation.brokerageAmount"
        render={({ field: { onChange, name, value } }) => (
          <NumericFormat
            customInput={TextField}
            error={!!errors.quoteCustomisation?.brokerageAmount}
            name={name}
            onValueChange={(v) => {
              onChange(v.value);
            }}
            variant="outlined"
            min={0}
            max={50}
            allowNegative={false}
            decimalScale={2}
            value={value}
            fullWidth
            disabled={isLoading}
            InputProps={{
              endAdornment: <InputAdornment position={'end'}>%</InputAdornment>,
              inputProps: { style: { textAlign: 'right' } },
            }}
          />
        )}
      />
    );
  };

  return (
    <Grid container columnSpacing={3} rowSpacing={1}>
      <Grid item xs={12} xl={6}>
        <FieldWrapper
          fieldId="originationFee"
          label="Origination Fee"
          error={!!errors.quoteCustomisation?.originationFee}
          errorMessage={errors.quoteCustomisation?.originationFee?.message}
          renderField={(error) => (
            <Controller
              name="quoteCustomisation.originationFee"
              render={({ field: { onChange, name, value } }) => (
                <NumericFormat
                  fullWidth
                  customInput={TextField}
                  error={error}
                  thousandSeparator={true}
                  name={name}
                  onValueChange={(v) => {
                    onChange(v.value);
                  }}
                  disabled={isLoading}
                  variant="outlined"
                  allowNegative={false}
                  value={value}
                  InputProps={{
                    startAdornment: <InputAdornment position="start">$</InputAdornment>,
                    inputProps: { style: { textAlign: 'right' } },
                  }}
                />
              )}
            />
          )}
        />
      </Grid>
      {!isForBusiness && (
        <Grid item xs={12} xl={6}>
          <FieldWrapper
            fieldId="customerRateReduction"
            label="Customer Rate Reduction"
            error={!!errors.quoteCustomisation?.customerRateReduction}
            errorMessage={errors.quoteCustomisation?.customerRateReduction?.message}
            renderField={(error) => (
              <Controller
                name="quoteCustomisation.customerRateReduction"
                render={({ field: { onChange, name, value } }) => (
                  <NumericFormat
                    customInput={TextField}
                    error={error}
                    name={name}
                    onValueChange={(v) => {
                      onChange(v.value);
                    }}
                    variant="outlined"
                    min={0}
                    max={10}
                    disabled={isLoading}
                    allowNegative={false}
                    decimalScale={2}
                    value={value}
                    fullWidth
                    InputProps={{
                      endAdornment: <InputAdornment position={'end'}>%</InputAdornment>,
                      inputProps: { style: { textAlign: 'right' } },
                    }}
                  />
                )}
              />
            )}
          />
        </Grid>
      )}
      {isForBusiness && (
        <>
          <Grid item xs={12} marginBottom={2}>
            <Typography variant={'h3'}>Brokerage</Typography>
          </Grid>
          <Grid item xs={12} xl={6}>
            <FieldWrapper
              fieldId="brokerageMethod"
              label="Method"
              error={!!errors.quoteCustomisation?.brokerageMethod}
              errorMessage={errors.quoteCustomisation?.brokerageMethod?.message}
              renderField={() => (
                <Controller
                  control={control}
                  name="quoteCustomisation.brokerageMethod"
                  render={({ field }) => (
                    <ToggleButtonGroup fullWidth {...field} exclusive id="brokerageMethod" disabled={isLoading}>
                      <ToggleButton value={'$'} onClick={() => handleClickMethod(BrokerageMethods.dollar)}>
                        $
                      </ToggleButton>
                      <ToggleButton value={'%'} onClick={() => handleClickMethod(BrokerageMethods.percent)}>
                        %
                      </ToggleButton>
                      <ToggleButton
                        sx={{ flexGrow: 1, textWrap: 'nowrap' }}
                        value={'preferredRate'}
                        onClick={() => handleClickMethod(BrokerageMethods.preferredRate)}
                      >
                        Preferred Rate
                      </ToggleButton>
                    </ToggleButtonGroup>
                  )}
                />
              )}
            />
          </Grid>
          {brokerageMethod === BrokerageMethods.preferredRate ? (
            <Grid item xs={12} xl={6}>
              <FieldWrapper
                fieldId="preferredRate"
                label={'Preferred Rate'}
                error={!!errors.quoteCustomisation?.preferredRate}
                errorMessage={errors.quoteCustomisation?.preferredRate?.message}
                renderField={(error) => (
                  <Controller
                    name="quoteCustomisation.preferredRate"
                    render={({ field: { onChange, name, value } }) => (
                      <NumericFormat
                        customInput={TextField}
                        error={error}
                        name={name}
                        onValueChange={(v) => {
                          onChange(v.value);
                        }}
                        variant="outlined"
                        min={0}
                        max={10}
                        allowNegative={false}
                        decimalScale={2}
                        value={value}
                        disabled={isLoading}
                        fullWidth
                        InputProps={{
                          endAdornment: <InputAdornment position={'end'}>%</InputAdornment>,
                          inputProps: { style: { textAlign: 'right' } },
                        }}
                      />
                    )}
                  />
                )}
              />
            </Grid>
          ) : (
            <Grid item xs={12} xl={6}>
              <FieldWrapper
                fieldId="brokerageAmount"
                label={
                  brokerageMethod === BrokerageMethods.dollar ? 'Brokerage Amount' : 'Brokerage Percentage (exGST)'
                }
                error={!!errors.quoteCustomisation?.brokerageAmount}
                errorMessage={errors.quoteCustomisation?.brokerageAmount?.message}
                renderField={() => brokerageField(brokerageMethod)}
              />
            </Grid>
          )}
        </>
      )}
    </Grid>
  );
};
