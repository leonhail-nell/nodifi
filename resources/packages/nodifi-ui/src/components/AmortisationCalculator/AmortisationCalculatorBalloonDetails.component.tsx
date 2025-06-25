import { Box, Stack, ToggleButton } from '@mui/material';
import { EnumsFinancialMethod } from '@nodifi/types';
import { Control, UseFormTrigger, useFormState, useWatch } from 'react-hook-form';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../Forms/PercentageField.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

type AmortisationCalculatorBalloonDetailsProps = {
  control: Control<AmortisationCalculatorFormSchemaType>;
  trigger: UseFormTrigger<AmortisationCalculatorFormSchemaType>;
};

export const AmortisationCalculatorBalloonDetails = ({
  control,
  trigger,
}: AmortisationCalculatorBalloonDetailsProps) => {
  const { errors } = useFormState({ control });
  const balloonMethod = useWatch({ control, name: 'balloon.method' });

  return (
    <Box width={'100%'}>
      <LayoutGrid container columnSpacing={2} breakPoints={{ xs: 4 }}>
        <FieldWrapper
          fieldId={'balloonMethod'}
          label={'Balloon Method'}
          renderField={(_, id) => (
            <ToggleButtonField control={control} name={'balloon.method'} id={id}>
              <ToggleButton value={EnumsFinancialMethod.Dollar}>$</ToggleButton>
              <ToggleButton value={EnumsFinancialMethod.Percentage}>%</ToggleButton>
            </ToggleButtonField>
          )}
        />

        <FieldWrapper
          fieldId={'balloonAmount'}
          label={'Net Balloon'}
          error={!!errors.balloon?.amount}
          errorMessage={errors.balloon?.amount?.message}
          renderField={(error, id) => (
            <Stack direction={'row'} spacing={2}>
              <CurrencyField
                id={id}
                control={control}
                name={'balloon.amount'}
                error={error}
                disabled={balloonMethod === EnumsFinancialMethod.Percentage}
                decimalScale={2}
                placeholder={'0.00'}
              />

              <PercentageField
                control={control}
                name={'balloon.percentage'}
                error={error}
                disabled={balloonMethod === EnumsFinancialMethod.Dollar}
                onBlur={() => trigger('balloon.amount')}
              />
            </Stack>
          )}
        />
      </LayoutGrid>
    </Box>
  );
};
