import { CurrencyField, FieldWrapper, PercentageField, ToggleButtonField } from '@/components';
import { AmortisationCalculatorType, TypeOfAmortisationCalculatorType } from '@/constants';
import { AmortisationCalculatorFormSchemaType } from '@/schemas';
import { EnumsFinancialMethod, TypeOfEnumsFinancialMethod } from '@/types/enums';
import { itemExists } from '@/utils';
import { Box, Stack, ToggleButton } from '@mui/material';
import Grid from '@mui/material/Unstable_Grid2';
import { Control, FieldErrors, UseFormTrigger } from 'react-hook-form';

type AmortisationCalculatorBrokerageProps = {
  control: Control<AmortisationCalculatorFormSchemaType>;
  type: TypeOfAmortisationCalculatorType;
  errors: FieldErrors<AmortisationCalculatorFormSchemaType>;
  trigger: UseFormTrigger<AmortisationCalculatorFormSchemaType>;
  brokerageMethod: TypeOfEnumsFinancialMethod;
};

export const AmortisationCalculatorBrokerage = ({
  control,
  type,
  errors,
  trigger,
  brokerageMethod,
}: AmortisationCalculatorBrokerageProps) => {
  return (
    <Box width={'100%'}>
      <Grid container columnSpacing={2}>
        <Grid xs={4}>
          <FieldWrapper
            fieldId={'brokerageMethod'}
            label={'Brokerage Method'}
            renderField={(_, id) => (
              <ToggleButtonField control={control} name={'brokerage.method'} id={id}>
                <ToggleButton value={'$'}>$</ToggleButton>
                <ToggleButton value={'%'}>%</ToggleButton>
              </ToggleButtonField>
            )}
          />
        </Grid>

        <Grid xs={4}>
          <FieldWrapper
            fieldId={'netBrokerage'}
            label={'Net Brokerage'}
            error={!!errors.brokerage?.amount}
            errorMessage={errors.brokerage?.amount?.message}
            renderField={(error, id) => (
              <Stack direction={'row'} spacing={1}>
                <CurrencyField
                  id={id}
                  control={control}
                  name={'brokerage.amount'}
                  error={error}
                  disabled={brokerageMethod === EnumsFinancialMethod.Percentage}
                  decimalScale={2}
                  placeholder={'0.00'}
                />

                <PercentageField
                  id={id}
                  control={control}
                  name={'brokerage.percentage'}
                  error={error}
                  disabled={brokerageMethod === EnumsFinancialMethod.Dollar}
                  onBlur={() => trigger('brokerage.amount')}
                />
              </Stack>
            )}
          />
        </Grid>

        {itemExists([AmortisationCalculatorType.ChattelMortgageSSA], type) && (
          <Grid xs={4}>
            <FieldWrapper
              fieldId={'itcApplies'}
              label={'ITC Applies'}
              tooltip="ITC applies for ANZ, BOW, Metro, Pepper, NAB and Judo"
              renderField={(_, id) => (
                <ToggleButtonField control={control} name={'itcApplies'} id={id}>
                  <ToggleButton value={false}>No</ToggleButton>
                  <ToggleButton value={true}>Yes</ToggleButton>
                </ToggleButtonField>
              )}
            />
          </Grid>
        )}
      </Grid>
    </Box>
  );
};
