import { Checkbox, FormControlLabel, Radio, RadioGroup, Stack, ToggleButton, Typography } from '@mui/material';
import { CalculatorsEnumsAggregationMethod, CalculatorsEnumsDataSource } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { FormProvider, useWatch } from 'react-hook-form';
import { useParams } from 'react-router';
import { Modal } from '../../../../constants';
import { useAvailableScorecards, useModal, useSummarisedFinancialsForm } from '../../../../hooks';
import { BaseDrawer } from '../../../common/BaseDrawer/BaseDrawer.component';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../../Forms/ToggleButtonField.component';

export const ConfigureSummarisedFinancialsDrawer = () => {
  const { application } = useParams();
  const [, close, isOpen] = useModal(Modal.ConfigureSummarisedFinancials);
  const { data: scorecards } = useAvailableScorecards(application);
  const { methods, store, loading } = useSummarisedFinancialsForm();

  const {
    setValue,
    register,
    control,
    formState: { errors },
  } = methods;

  const [selectedMethod, selectedStructures, dataSource] = useWatch({
    control,
    name: ['method', 'scorecards', 'dataSource'],
  });

  const filteredStructures = useMemo(() => scorecards?.map((scorecard) => scorecard.scorecardId) ?? [], [scorecards]);

  const handleChangeMethod = useCallback(
    (value: string) => {
      if (value === CalculatorsEnumsAggregationMethod.Automatic) {
        setValue('dataSource', CalculatorsEnumsDataSource.All);
        setValue('scorecards', filteredStructures);
      } else {
        setValue('dataSource', null);
        setValue('scorecards', []);
      }
    },
    [filteredStructures, setValue]
  );

  const handleBusinessChange = useCallback(
    (event: React.ChangeEvent<HTMLInputElement>) => {
      if (selectedStructures.includes(event.target.value)) {
        return setValue(
          'scorecards',
          selectedStructures.filter((id) => id !== event.target.value)
        );
      }

      return setValue('scorecards', [...selectedStructures, event.target.value]);
    },
    [selectedStructures, setValue]
  );

  const handleDataSourceChange = useCallback(
    (_: React.MouseEvent<HTMLElement>, value: string) => {
      if (value === CalculatorsEnumsDataSource.Manual) {
        return setValue('scorecards', []);
      }

      return setValue('scorecards', filteredStructures);
    },
    [setValue, filteredStructures]
  );

  const handleSave = useCallback(() => {
    if (dataSource === CalculatorsEnumsDataSource.All && selectedStructures.length === 0) {
      setValue('scorecards', filteredStructures);
    }
  }, [dataSource, selectedStructures, setValue, filteredStructures]);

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
          loading,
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
            <Typography id={'method-radio-buttons'} variant={'h5'}>
              Method
            </Typography>

            <RadioGroup
              aria-labelledby={'method-radio-buttons-label'}
              defaultValue={'auto-populate'}
              name={'method-radio-buttons-group'}
              onChange={(_, value) => handleChangeMethod(value)}
            >
              <Stack spacing={2}>
                <FieldWrapper
                  fieldId={'automatic'}
                  renderField={() => (
                    <FormControlLabel
                      control={
                        <Radio
                          id={'Automatic'}
                          value={CalculatorsEnumsAggregationMethod.Automatic}
                          checked={selectedMethod === CalculatorsEnumsAggregationMethod.Automatic}
                          {...register('method')}
                        />
                      }
                      label={
                        <Stack>
                          <Typography variant={'body2'}>Automatically Populate Data</Typography>
                          <Typography>
                            Select which structures to use and automatically merge their financial scorecards. Financial
                            data is kept up to date when a structure's individual financial scorecard is updated.
                          </Typography>
                        </Stack>
                      }
                    />
                  )}
                />

                <FieldWrapper
                  fieldId={'manual'}
                  renderField={() => (
                    <FormControlLabel
                      control={
                        <Radio
                          id={'Manual'}
                          value={CalculatorsEnumsAggregationMethod.Manual}
                          checked={selectedMethod === CalculatorsEnumsAggregationMethod.Manual}
                          {...register('method')}
                        />
                      }
                      label={
                        <Stack>
                          <Typography variant={'body2'}>Manually Input Data</Typography>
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
              <Typography variant={'h5'}>Financial Data</Typography>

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
                <Stack spacing={1} data-testid={'data-source-manual-options'}>
                  <Typography variant={'h6'}>Entities</Typography>

                  {errors.scorecards?.message && (
                    <Stack spacing={1}>
                      <Typography sx={(theme) => ({ color: theme.palette.error.main })}>
                        {errors.scorecards.message}
                      </Typography>
                    </Stack>
                  )}
                  {scorecards?.map((scorecard, index) => (
                    <FormControlLabel
                      key={`${scorecard.entityName}-${index}`}
                      control={
                        <Checkbox
                          value={scorecard.scorecardId}
                          checked={selectedStructures.includes(scorecard.scorecardId)}
                          onChange={handleBusinessChange}
                        />
                      }
                      label={
                        <Stack>
                          <Typography variant={'body2'}>{scorecard.entityName}</Typography>
                          <Typography variant={'subtitle2'}>{scorecard.entityType}</Typography>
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
