import { Box } from '@mui/material';
import { NodifiEnumValuesIncomeVerificationMethod, NodifiEnumValuesReportingPeriod } from '@nodifi/types';
import { Control } from 'react-hook-form';
import { EditBusinessIncomeFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { AutocompleteField } from '../Forms/AutocompleteField.component';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const EditBusinessIncomeForm = ({ control }: { control: Control<EditBusinessIncomeFormSchemaType> }) => {
  return (
    <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
      <FieldWrapper
        label={'Income Verification Method'}
        fieldId={'incomeVerificationMethod'}
        renderField={(error, id) => (
          <AutocompleteField
            control={control}
            name={'incomeVerificationMethod'}
            options={Object.values(NodifiEnumValuesIncomeVerificationMethod)}
            id={id}
            error={error}
            fullWidth
          />
        )}
      />

      <FieldWrapper
        label={'Reporting Period'}
        fieldId={'reportingPeriod'}
        renderField={(error, id) => (
          <AutocompleteField
            control={control}
            name={'reportingPeriod'}
            options={Object.values(NodifiEnumValuesReportingPeriod)}
            id={id}
            error={error}
            fullWidth
          />
        )}
      />

      <Box />
      <Box />

      <FieldWrapper
        label={'Revenue'}
        fieldId={'revenue'}
        renderField={(error, id) => (
          <CurrencyField
            id={id}
            error={error}
            control={control}
            name={'revenue'}
            decimalScale={2}
            placeholder={'0.00'}
          />
        )}
      />

      <FieldWrapper
        label={'Depreciation'}
        fieldId={'depreciation'}
        renderField={(error, id) => (
          <CurrencyField
            id={id}
            error={error}
            control={control}
            name={'depreciation'}
            decimalScale={2}
            placeholder={'0.00'}
          />
        )}
      />

      <FieldWrapper
        label={'Profit Before Tax (Annual)'}
        fieldId={'profitBeforeTaxAnnual'}
        renderField={(error, id) => (
          <CurrencyField
            id={id}
            error={error}
            control={control}
            name={'profitBeforeTaxAnnual'}
            decimalScale={2}
            placeholder={'0.00'}
          />
        )}
      />
    </LayoutGrid>
  );
};
