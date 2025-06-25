import { Box } from '@mui/material';
import { t } from '@nodifi/i18n';
import { TypeOfEnumsApplicationsProductType } from '@nodifi/types';
import { Control, useFormState } from 'react-hook-form';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../Forms/PercentageField.component';

type AmortisationCalculatorFundingDetailsProps = {
  control: Control<AmortisationCalculatorFormSchemaType>;
  type: TypeOfEnumsApplicationsProductType;
};

export const AmortisationCalculatorFundingDetails = ({ control, type }: AmortisationCalculatorFundingDetailsProps) => {
  const { errors } = useFormState({ control });

  return (
    <Box width={'100%'}>
      <LayoutGrid container columnSpacing={2} breakPoints={{ xs: 12, sm: 4 }}>
        <FieldWrapper
          fieldId={'requiredAmount'}
          label={'Required Amount'}
          error={!!errors.purchaseAmount}
          errorMessage={errors.purchaseAmount?.message}
          renderField={(error, id) => (
            <CurrencyField
              id={id}
              control={control}
              name={'purchaseAmount'}
              error={error}
              decimalScale={2}
              placeholder={'0.00'}
              maxValue={799_999_999}
            />
          )}
        />

        <FieldWrapper
          fieldId={'wholesaleRate'}
          label={t(`wholesaleRateLabel.${type}`, { ns: 'amortisationCalculator' })}
          error={!!errors.wholesaleRate}
          errorMessage={errors.wholesaleRate?.message}
          renderField={(error, id) => (
            <PercentageField id={id} control={control} name={'wholesaleRate'} error={error} />
          )}
        />
      </LayoutGrid>
    </Box>
  );
};
