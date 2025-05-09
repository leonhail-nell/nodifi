import { InputAdornment, Stack, TextField, ToggleButton } from '@mui/material';
import { EnumsFinancialMethod } from '@nodifi/types';
import { Control, useFormState, useWatch } from 'react-hook-form';
import { EditLoanSpecificDetailsSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../Forms/PercentageField.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

interface BalloonFormProps {
  control: Control<EditLoanSpecificDetailsSchemaType>;
}

export const BalloonForm = ({ control }: BalloonFormProps) => {
  const { errors } = useFormState({ control });
  const balloonMethod = useWatch({ control, name: 'balloon.method' });
  const amountRequired = useWatch({ control, name: 'requiredLoanAmount' });

  return (
    <>
      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6, xl: 4 }} alignItems={'center'}>
        <LayoutGridItem size={{ xs: 12, sm: 6, xl: 4 }}>
          <FieldWrapper
            fieldId={'balloon.method'}
            label={'Balloon Method'}
            renderField={(_, id) => (
              <ToggleButtonField control={control} name={'balloon.method'} id={id}>
                <ToggleButton value={EnumsFinancialMethod.Dollar}>$</ToggleButton>
                <ToggleButton value={EnumsFinancialMethod.Percentage}>%</ToggleButton>
              </ToggleButtonField>
            )}
          />
        </LayoutGridItem>

        <LayoutGridItem size={{ xs: 12, sm: 6, xl: 4 }}>
          <FieldWrapper
            fieldId={'balloonAmount'}
            label={'Net Balloon'}
            error={!!errors.balloon?.amount}
            errorMessage={errors.balloon?.amount?.message}
            renderField={(error, id) => (
              <Stack direction={'row'} spacing={2}>
                <CurrencyField
                  fullWidth
                  id={id}
                  control={control}
                  name={'balloon.amount'}
                  error={error}
                  disabled={balloonMethod === EnumsFinancialMethod.Percentage}
                  decimalScale={2}
                  placeholder={'0.00'}
                />

                {balloonMethod !== EnumsFinancialMethod.Percentage && Number(amountRequired) === 0 && (
                  <TextField
                    fullWidth
                    disabled={true}
                    value={'N/A'}
                    slotProps={{
                      htmlInput: {
                        style: { textAlign: 'right' },
                      },
                      input: {
                        endAdornment: <InputAdornment position="end">%</InputAdornment>,
                      },
                    }}
                  />
                )}

                {(balloonMethod === EnumsFinancialMethod.Percentage || Number(amountRequired) > 0) && (
                  <PercentageField
                    fullWidth
                    control={control}
                    name={'balloon.percentage'}
                    error={error}
                    disabled={balloonMethod === EnumsFinancialMethod.Dollar}
                  />
                )}
              </Stack>
            )}
          />
        </LayoutGridItem>
      </LayoutGrid>
    </>
  );
};
