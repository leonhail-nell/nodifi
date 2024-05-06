import { BaseDrawer, FieldWrapper } from '@/components';
import { Modal } from '@/constants';
import { useBusinesses, useModal, useSummarisedFinancialsForm } from '@/hooks';
import { CalculatorsEnumsAggregationMethod } from '@/types/enums';
import { Checkbox, FormControlLabel, Radio, RadioGroup, Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { FormProvider } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const ConfigureSummarisedFinancialsDrawer = () => {
  const { application } = useParams();
  const [, close, isOpen] = useModal(Modal.ConfigureSummarisedFinancials);
  const { data: businesses } = useBusinesses(application);
  const { methods, store } = useSummarisedFinancialsForm();

  const { setValue, watch, register } = methods;

  const selectedMethod = watch('method');
  const selectedBusinesses = watch('businesses');

  const handleBusinessChange = useCallback(
    (event: React.ChangeEvent<HTMLInputElement>) => {
      if (selectedBusinesses.includes(event.target.value)) {
        return setValue(
          'businesses',
          selectedBusinesses.filter((id) => id !== event.target.value)
        );
      }

      return setValue('businesses', [...selectedBusinesses, event.target.value]);
    },
    [selectedBusinesses, setValue]
  );

  return (
    <BaseDrawer
      title={'Configure Summarised Financials'}
      open={isOpen}
      onClose={close}
      primaryAction={{
        text: 'Save',
        onClick: store,
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
      }}
    >
      <Stack spacing={3}>
        <FormProvider {...methods}>
          <Stack spacing={2}>
            <Typography id="method-radio-buttons" variant="h6">
              Method
            </Typography>

            <RadioGroup
              aria-labelledby="method-radio-buttons-label"
              defaultValue="auto-populate"
              name="method-radio-buttons-group"
            >
              <Stack spacing={2}>
                <FieldWrapper
                  fieldId="automatic"
                  renderField={() => (
                    <FormControlLabel
                      control={
                        <Radio
                          id="Automatic"
                          value={CalculatorsEnumsAggregationMethod.Automatic}
                          checked={selectedMethod === CalculatorsEnumsAggregationMethod.Automatic}
                          {...register('method')}
                        />
                      }
                      label={
                        <Stack>
                          <Typography variant="body2">Automatically Populate Data</Typography>
                          <Typography>
                            Select which businesses to use and automatically merge their financial scorecards. Financial
                            data is kept up to date when a business’ individual financial scorecard is updated.
                          </Typography>
                        </Stack>
                      }
                    />
                  )}
                />

                <FieldWrapper
                  fieldId="manual"
                  onChange={() => setValue('businesses', [])}
                  renderField={() => (
                    <FormControlLabel
                      control={
                        <Radio
                          id="Manual"
                          value={CalculatorsEnumsAggregationMethod.Manual}
                          checked={selectedMethod === CalculatorsEnumsAggregationMethod.Manual}
                          {...register('method')}
                        />
                      }
                      label={
                        <Stack>
                          <Typography variant="body2">Manually Input Data</Typography>
                          <Typography>
                            Enter custom summarised financial data for the consolidated lending group.{' '}
                          </Typography>
                        </Stack>
                      }
                    />
                  )}
                />
              </Stack>
            </RadioGroup>
          </Stack>
          {selectedMethod === CalculatorsEnumsAggregationMethod.Automatic && (
            <Stack spacing={2}>
              <Typography variant="h6">Select Businesses</Typography>

              <Stack spacing={1}>
                {businesses?.map((business, index) => (
                  <FormControlLabel
                    key={`${business.businessName}-${index}`}
                    control={
                      <Checkbox
                        value={business.financialScorecardId}
                        checked={selectedBusinesses.includes(business.financialScorecardId)}
                        onChange={handleBusinessChange}
                      />
                    }
                    label={
                      <Stack>
                        <Typography variant="body2">{business.legalEntityName}</Typography>

                        <Typography>
                          {business.entityType?.name}{' '}
                          {!business.financialScorecardId && (
                            <Typography component="span" sx={(theme) => ({ color: theme.palette.error.main })}>
                              (No Data)
                            </Typography>
                          )}
                        </Typography>
                      </Stack>
                    }
                  />
                ))}
              </Stack>
            </Stack>
          )}
        </FormProvider>
      </Stack>
    </BaseDrawer>
  );
};
