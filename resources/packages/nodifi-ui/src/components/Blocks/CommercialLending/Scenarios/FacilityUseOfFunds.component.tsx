import { CurrencyField, FieldWrapper } from '@/components/Forms';
import { LayoutGrid, LayoutGridItem } from '@/components/common';
import { SaveScenarioFacilitySchemaType } from '@/schemas';
import { TextField } from '@mui/material';
import { useFormContext } from 'react-hook-form';

interface FacilityUseOfFundsProps {
  calculations?: App.ApplicationForms.CommercialScenarios.Data.Facilities.CalculateScenarioFacilityRepaymentsData;
  isCalculating: boolean;
}

export const FacilityUseOfFunds = ({ calculations, isCalculating }: FacilityUseOfFundsProps) => {
  const {
    formState: { errors },
    control,
    register,
  } = useFormContext<SaveScenarioFacilitySchemaType>();

  return (
    <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
      <LayoutGridItem breakPoints={{ xs: 12, sm: 3 }}>
        <FieldWrapper
          label="Additional Funds"
          fieldId="additionalFunds"
          renderField={() => (
            <CurrencyField
              name="additionalFunds"
              control={control}
              value={isCalculating ? '' : calculations?.additionalFunds.value}
              placeholder="loading..."
              allowNegative
              disabled
              decimalScale={2}
            />
          )}
        />
      </LayoutGridItem>
      <LayoutGridItem breakPoints={{ xs: 12, sm: 9 }}>
        <FieldWrapper
          fieldId={'useOfFunds'}
          label={'Use of Funds'}
          error={!!errors.useOfFunds}
          errorMessage={errors.useOfFunds?.message}
          renderField={(error, id) => (
            <TextField
              {...register('useOfFunds', { shouldUnregister: true })}
              id={id}
              name={'useOfFunds'}
              error={error}
            />
          )}
        />
      </LayoutGridItem>
    </LayoutGrid>
  );
};
