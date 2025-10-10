import { Autocomplete, Stack, TextField, Typography } from '@mui/material';
import { generateQuarters } from '@nodifi/utils';
import { format } from 'date-fns';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { BaseDrawerSizes, Modal } from '../../constants';
import { useModal } from '../../hooks';
import { BASCalculatorQuarterOption } from '../../types';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
export interface BASCalculatorDrawerProps {
  onSave: (quarters: BASCalculatorQuarterOption[]) => void;
}

export const BASCalculatorDrawer = ({ onSave }: BASCalculatorDrawerProps) => {
  const basCalculatorQuarterOptions = useMemo(() => generateQuarters<BASCalculatorQuarterOption>(new Date(), -16), []);
  const last4thQuarter = useMemo(() => basCalculatorQuarterOptions.at(3), [basCalculatorQuarterOptions]);
  const [quarterFromValue, setQuarterFromValue] = useState<BASCalculatorQuarterOption | undefined>(last4thQuarter);
  const [quarterToValue, setQuarterToValue] = useState<BASCalculatorQuarterOption | undefined>();
  const [quarterToOptions, setQuarterToOptions] = useState<BASCalculatorQuarterOption[]>([]);

  const [, close, isOpen] = useModal(Modal.BASCalculatorQuarters);

  const getQuarterToOptions = useMemo(() => {
    const targetIndex = basCalculatorQuarterOptions.findIndex((option) => {
      if (quarterFromValue) {
        return option.quarter === quarterFromValue.quarter && option.startDate === quarterFromValue.startDate;
      }
      return false;
    });
    return basCalculatorQuarterOptions.slice(Math.max(0, targetIndex - 3), targetIndex + 1);
  }, [quarterFromValue, basCalculatorQuarterOptions]);

  const handleSave = useCallback(() => {
    const targetIndex = quarterToOptions.findIndex((option) => {
      if (quarterToValue) {
        return option.quarter === quarterToValue.quarter && option.startDate === quarterToValue.startDate;
      }
      return false;
    });
    onSave(quarterToOptions.slice(targetIndex).reverse());
    close();
  }, [quarterToOptions, quarterToValue, onSave, close]);

  const getQuarterOptionLabel = useCallback((option: BASCalculatorQuarterOption): string => {
    return `Q${option.quarter} ${format(option.startDate, 'yyyy')} ${format(option.startDate, 'MMMM')} - ${format(
      option.endDate,
      'MMMM'
    )}`;
  }, []);

  useEffect(() => {
    setQuarterToValue(getQuarterToOptions.at(0));
    setQuarterToOptions(getQuarterToOptions);
  }, [quarterFromValue, getQuarterToOptions]);

  return (
    <BaseDrawer
      open={isOpen}
      title={'Edit Quarters'}
      onClose={() => close()}
      secondaryAction={{
        text: 'Cancel',
        onClick: () => close(),
        buttonProps: {
          variant: 'light',
        },
      }}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
      }}
      size={BaseDrawerSizes.sm}
    >
      <Stack spacing={2}>
        <Typography>Please select up to four consecutive quarters to run the BAS Profit Calculator against.</Typography>
        <FieldWrapper
          fieldId="quarterFrom"
          label="Quarter from"
          renderField={() => (
            <Autocomplete
              disableClearable
              value={quarterFromValue}
              id="quarterFrom"
              onChange={(_, option) => {
                setQuarterFromValue(option);
              }}
              options={basCalculatorQuarterOptions}
              getOptionLabel={(option: BASCalculatorQuarterOption) => getQuarterOptionLabel(option)}
              renderOption={(props, option: BASCalculatorQuarterOption) => (
                <li {...props}>{getQuarterOptionLabel(option)}</li>
              )}
              fullWidth
              renderInput={(params) => <TextField {...params} />}
            />
          )}
        />
        <FieldWrapper
          fieldId="quarterTo"
          label="Quarter to"
          renderField={() => (
            <Autocomplete
              disableClearable
              id="quarterTo"
              value={quarterToValue}
              onChange={(_, option) => {
                setQuarterToValue(option);
              }}
              options={quarterToOptions}
              getOptionLabel={(option: BASCalculatorQuarterOption) => getQuarterOptionLabel(option)}
              renderOption={(props, option: BASCalculatorQuarterOption) => (
                <li {...props}>{getQuarterOptionLabel(option)}</li>
              )}
              fullWidth
              renderInput={(params) => <TextField {...params} />}
            />
          )}
        />
      </Stack>
    </BaseDrawer>
  );
};
