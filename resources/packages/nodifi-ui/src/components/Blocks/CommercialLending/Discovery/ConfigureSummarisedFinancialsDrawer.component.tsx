import { Checkbox, FormControlLabel, Radio, RadioGroup, Stack, ToggleButton, Typography } from '@mui/material';
import { CalculatorsEnumsAggregationMethod, CalculatorsEnumsDataSource } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { FormProvider } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { Modal } from '../../../../constants';
import { useBusinesses, useModal, useSummarisedFinancialsForm } from '../../../../hooks';
import { BaseDrawer } from '../../../common/BaseDrawer/BaseDrawer.component';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../../Forms/ToggleButtonField.component';

export const ConfigureSummarisedFinancialsDrawer = () => {
  const { application } = useParams();
  const [, close, isOpen] = useModal(Modal.ConfigureSummarisedFinancials);
  const { data: businesses } = useBusinesses(application);
  const { methods, store, loading } = useSummarisedFinancialsForm();

  const {
    setValue,
    watch,
    register,
    control,
    formState: { errors },
  } = methods;

  const selectedMethod = watch('method');
  const selectedBusinesses = watch('businesses');
  const dataSource = watch('dataSource');

  const filteredBusinesses = useMemo(
    () =>
      businesses
        ?.filter((business) => business?.financialScorecardId)
        ?.map((business) => business.financialScorecardId) ?? [],
    [businesses]
  );

  const handleChangeMethod = useCallback(
    (value: string) => {
      if (value === CalculatorsEnumsAggregationMethod.Automatic) {
        setValue('dataSource', CalculatorsEnumsDataSource.All);
        setValue('businesses', filteredBusinesses);
      } else {
        setValue('dataSource', null);
        setValue('businesses', []);
      }
    },
    [filteredBusinesses, setValue]
  );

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

  const handleDataSourceChange = useCallback(
    (_: React.MouseEvent<HTMLElement>, value: string) => {
      if (value === CalculatorsEnumsDataSource.Manual) {
        return setValue('businesses', []);
      }

      return setValue('businesses', filteredBusinesses);
    },
    [setValue, filteredBusinesses]
  );

  const handleSave = useCallback(() => {
    if (dataSource === CalculatorsEnumsDataSource.All && selectedBusinesses.length === 0) {
      setValue('businesses', filteredBusinesses);
    }
  }, [dataSource, selectedBusinesses, setValue, filteredBusinesses]);

  return (
    <BaseDrawer
      title={'Configure Summarised Financials'}
      open={isOpen}
      onClose={close}
      primaryAction={{
        text: 'Save',
        onClick: () => {
          handleSave();
          store();
        },
        buttonProps: {
          name: 'save-summarised-financials',
          loading: loading,
        },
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
              onChange={(_, value) => handleChangeMethod(value)}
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
              <Typography variant="h6">Financial Data</Typography>

              <Stack spacing={1}>
                <FieldWrapper
                  fieldId={'dataSource'}
                  label={'Data source'}
                  renderField={(_, id) => (
                    <ToggleButtonField
                      name={'dataSource'}
                      id={id}
                      control={control}
                      onChange={handleDataSourceChange}
                      exclusive
                    >
                      <ToggleButton value={CalculatorsEnumsDataSource.All}>Use All</ToggleButton>
                      <ToggleButton value={CalculatorsEnumsDataSource.Manual}>Manual Select</ToggleButton>
                    </ToggleButtonField>
                  )}
                />
              </Stack>

              {dataSource === CalculatorsEnumsDataSource.Manual && (
                <Stack spacing={1} data-testid="data-source-manual-options">
                  {errors.businesses?.message && (
                    <Stack spacing={1}>
                      <Typography sx={(theme) => ({ color: theme.palette.error.main })}>
                        {errors.businesses.message}
                      </Typography>
                    </Stack>
                  )}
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
                          <Typography variant="body2">{business.name}</Typography>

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
              )}
            </Stack>
          )}
        </FormProvider>
      </Stack>
    </BaseDrawer>
  );
};
