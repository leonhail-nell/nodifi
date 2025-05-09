import { InputAdornment, Stack, TextField, ToggleButton } from '@mui/material';
import { EnablementEnumsBrokerageMethod, EnumsApplicationsProductType } from '@nodifi/types';
import { useMemo } from 'react';
import { Control, useFormState, useWatch } from 'react-hook-form';
import { EditLoanSpecificDetailsSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../Forms/PercentageField.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

interface LoanTermBrokerageProps {
  control: Control<EditLoanSpecificDetailsSchemaType>;
}
export const LoanBrokerageForm = ({ control }: LoanTermBrokerageProps) => {
  const { errors } = useFormState({ control });

  const brokerageMethod = useWatch({ control, name: 'brokerage.method' });

  const amountRequired = useWatch({ control, name: 'requiredLoanAmount' });

  const productType = useWatch({ control, name: 'productType' });

  const showItcApplies = useMemo(() => productType === EnumsApplicationsProductType.ChattelMortgageSSA, [productType]);

  const showPercentageOption = useMemo(
    () =>
      productType !== EnumsApplicationsProductType.ConsumerLoan &&
      productType !== EnumsApplicationsProductType.PersonalLoan,
    [productType]
  );

  return (
    <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6, xl: 4 }} alignItems={'center'}>
      <LayoutGridItem size={{ xs: 12, sm: 6, xl: 4 }}>
        <FieldWrapper
          fieldId={'brokerage.method'}
          label={'Brokerage Method'}
          renderField={(_, id) => (
            <ToggleButtonField control={control} name={'brokerage.method'} id={id}>
              <ToggleButton value={EnablementEnumsBrokerageMethod.IncGstDollar}>Inc GST $</ToggleButton>
              <ToggleButton value={EnablementEnumsBrokerageMethod.ExGstDollar}>Ex GST $</ToggleButton>
              {showPercentageOption && (
                <ToggleButton value={EnablementEnumsBrokerageMethod.ExGstPercentage}>Ex GST %</ToggleButton>
              )}
            </ToggleButtonField>
          )}
        />
      </LayoutGridItem>

      <LayoutGridItem size={{ xs: 12, sm: 6, xl: 4 }}>
        <FieldWrapper
          fieldId={'brokerageAmount'}
          label={'Brokerage Inc GST'}
          error={!!errors.brokerage?.amountIncGst}
          errorMessage={errors.brokerage?.amountIncGst?.message}
          renderField={(error, id) => (
            <CurrencyField
              fullWidth
              id={id}
              control={control}
              name={'brokerage.amountIncGst'}
              error={error}
              disabled={brokerageMethod !== EnablementEnumsBrokerageMethod.IncGstDollar}
              decimalScale={2}
              placeholder={'0.00'}
            />
          )}
        />
      </LayoutGridItem>

      <LayoutGridItem size={{ xs: 12, sm: 6, xl: 4 }}>
        <FieldWrapper
          fieldId={'brokerageAmount'}
          label={'Brokerage Ex GST'}
          error={!!errors.brokerage?.amountExGst}
          errorMessage={errors.brokerage?.amountExGst?.message}
          renderField={(error, id) => (
            <Stack direction={'row'} spacing={2}>
              <CurrencyField
                fullWidth
                id={id}
                control={control}
                name={'brokerage.amountExGst'}
                error={error}
                disabled={brokerageMethod !== EnablementEnumsBrokerageMethod.ExGstDollar}
                decimalScale={2}
                placeholder={'0.00'}
              />

              {brokerageMethod !== EnablementEnumsBrokerageMethod.ExGstPercentage &&
                Number(amountRequired) === 0 &&
                showPercentageOption && (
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

              {(brokerageMethod === EnablementEnumsBrokerageMethod.ExGstPercentage || Number(amountRequired) > 0) &&
                showPercentageOption && (
                  <PercentageField
                    fullWidth
                    control={control}
                    name={'brokerage.percentageExGst'}
                    error={error}
                    disabled={brokerageMethod !== EnablementEnumsBrokerageMethod.ExGstPercentage}
                  />
                )}
            </Stack>
          )}
        />
      </LayoutGridItem>

      {showItcApplies && (
        <LayoutGridItem size={{ xs: 12, sm: 6, xl: 4 }}>
          <FieldWrapper
            label="ITC Applies"
            tooltip="ITC applies for ANZ, BOQ Metro, Pepper, NAB and Judo"
            fieldId="itcApplies"
            renderField={() => (
              <ToggleButtonField control={control} name={'itcApplies'}>
                <ToggleButton value={false}>No</ToggleButton>
                <ToggleButton value={true}>Yes</ToggleButton>
              </ToggleButtonField>
            )}
          />
        </LayoutGridItem>
      )}
    </LayoutGrid>
  );
};
