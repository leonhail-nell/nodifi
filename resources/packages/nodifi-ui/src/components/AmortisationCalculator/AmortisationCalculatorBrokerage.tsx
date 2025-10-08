import { Box, Stack, ToggleButton } from '@mui/material';
import { EnumsFinancialMethod, TypeOfEnumsApplicationsProductType } from '@nodifi/types';
import { itemExists } from '@nodifi/utils';
import { Control, UseFormTrigger, useFormState, useWatch } from 'react-hook-form';
import { ProductType } from '../../constants';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../Forms/PercentageField.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

type AmortisationCalculatorBrokerageProps = {
  control: Control<AmortisationCalculatorFormSchemaType>;
  type: TypeOfEnumsApplicationsProductType;
  trigger: UseFormTrigger<AmortisationCalculatorFormSchemaType>;
};

export const AmortisationCalculatorBrokerage = ({ control, type, trigger }: AmortisationCalculatorBrokerageProps) => {
  const { errors } = useFormState({ control });
  const brokerageMethod = useWatch({ control, name: 'brokerage.method' });

  return (
    <Box width={'100%'}>
      <LayoutGrid container columnSpacing={2} breakPoints={{ xs: 4 }}>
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
        <FieldWrapper
          fieldId={'netBrokerage'}
          label={'Brokerage Ex GST'}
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
        {itemExists([ProductType.ChattelMortgageSSA], type) && (
          <FieldWrapper
            fieldId={'itcApplies'}
            label={'ITC Applies'}
            tooltip="ITC applies for ANZ, BOQ Metro, Pepper, NAB and Judo"
            renderField={(_, id) => (
              <ToggleButtonField control={control} name={'itcApplies'} id={id}>
                <ToggleButton value={false}>No</ToggleButton>
                <ToggleButton value={true}>Yes</ToggleButton>
              </ToggleButtonField>
            )}
          />
        )}
      </LayoutGrid>
    </Box>
  );
};
